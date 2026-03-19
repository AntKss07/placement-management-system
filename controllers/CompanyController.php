<?php
// ─────────────────────────────────────────────────────────
// COMPANY CONTROLLER
// Dashboard, Jobs CRUD, Applications, Interviews, Offers, Analytics
// ─────────────────────────────────────────────────────────
class CompanyController extends Controller {

    private int $companyId;

    private function init(): void {
        $this->requireRole('company');
        $this->companyId = (int)$_SESSION['user']['id'];
    }

    public function index(?string $p = null, ?string $s = null): void {
        $this->redirect('company/dashboard');
    }

    // ══ DASHBOARD ══
    public function dashboard(?string $p = null, ?string $s = null): void {
        $this->init();
        $db  = Database::connect();
        $cid = $this->companyId;

        $stats = [
            'open_jobs'       => $db->prepare("SELECT COUNT(*) FROM job_postings WHERE company_id=? AND status='open'")->execute([$cid]) ? 0 : 0,
            'total_apps'      => 0,
            'shortlisted'     => 0,
            'scheduled_today' => 0,
            'placed'          => 0,
        ];
        // requery properly
        $q = fn($sql, $params=[]) => (int)$db->prepare($sql)->execute($params) ?
            (($s2 = $db->prepare($sql)) && $s2->execute($params) ? (int)$s2->fetchColumn() : 0) : 0;

        $run = function(string $sql, array $params=[]) use ($db): int {
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            return (int)$stmt->fetchColumn();
        };

        $stats = [
            'open_jobs'       => $run("SELECT COUNT(*) FROM job_postings WHERE company_id=? AND status='open'",[$cid]),
            'total_apps'      => $run("SELECT COUNT(*) FROM applications WHERE company_id=?",[$cid]),
            'shortlisted'     => $run("SELECT COUNT(*) FROM applications WHERE company_id=? AND application_status='Shortlisted'",[$cid]),
            'scheduled_today' => $run("SELECT COUNT(*) FROM interviews WHERE company_id=? AND interview_date=CURDATE() AND status='Scheduled'",[$cid]),
            'placed'          => $run("SELECT COUNT(*) FROM placements WHERE company_id=?",[$cid]),
        ];

        // Recent applications
        $stmt = $db->prepare("SELECT a.*, s.name AS student_name, s.cgpa, s.department, j.job_title
            FROM applications a JOIN students s ON a.student_id=s.student_id JOIN job_postings j ON a.job_id=j.job_id
            WHERE a.company_id=? ORDER BY a.applied_at DESC LIMIT 10");
        $stmt->execute([$cid]);
        $recentApps = $stmt->fetchAll();

        // App status distribution for chart
        $statusDist = $db->prepare("SELECT application_status, COUNT(*) AS cnt FROM applications WHERE company_id=? GROUP BY application_status");
        $statusDist->execute([$cid]);
        $statusData = $statusDist->fetchAll();

        // Jobs with vacancy status
        $jobsStmt = $db->prepare("SELECT * FROM job_postings WHERE company_id=? AND status='open' ORDER BY created_at DESC LIMIT 5");
        $jobsStmt->execute([$cid]);
        $activeJobs = $jobsStmt->fetchAll();

        $pageTitle = 'Company Dashboard';
        $this->render('company/dashboard', compact('stats','recentApps','statusData','activeJobs','pageTitle'));
    }

    // ══ JOBS ══
    public function jobs(?string $p = null, ?string $s = null): void {
        $this->init();
        $db     = Database::connect();
        $cid    = $this->companyId;
        $status = $_GET['status'] ?? '';

        $where  = $status ? "WHERE company_id=? AND status=?" : "WHERE company_id=?";
        $params = $status ? [$cid, $status] : [$cid];

        $stmt = $db->prepare("SELECT j.*, (SELECT COUNT(*) FROM applications a WHERE a.job_id=j.job_id) AS app_count
            FROM job_postings j {$where} ORDER BY j.created_at DESC");
        $stmt->execute($params);
        $jobs      = $stmt->fetchAll();
        $pageTitle = 'My Job Postings';
        $csrf      = $this->generateCsrf();
        $this->render('company/jobs/index', compact('jobs','status','pageTitle','csrf'));
    }

    public function jobs_create(?string $p = null, ?string $s = null): void {
        $this->init();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->jobs_store();
            return;
        }
        $pageTitle = 'Post a New Job';
        $csrf      = $this->generateCsrf();
        $this->render('company/jobs/create', compact('pageTitle','csrf'));
    }

    private function jobs_store(): void {
        $this->verifyCsrf();
        $db   = Database::connect();
        $cid  = $this->companyId;
        $vacancies = max(1, (int)($_POST['total_vacancies'] ?? 1));

        $data = [
            'company_id'          => $cid,
            'job_title'           => trim($_POST['job_title'] ?? ''),
            'job_description'     => trim($_POST['job_description'] ?? ''),
            'job_type'            => $_POST['job_type'] ?? 'Full-time',
            'total_vacancies'     => $vacancies,
            'filled_positions'    => 0,
            'remaining_vacancies' => $vacancies,
            'package_ctc'         => trim($_POST['package_ctc'] ?? ''),
            'package_min'         => (float)($_POST['package_min'] ?? 0),
            'package_max'         => (float)($_POST['package_max'] ?? 0),
            'location'            => trim($_POST['location'] ?? ''),
            'required_skills'     => json_encode(array_filter(explode(',', ($_POST['required_skills'] ?? '')))),
            'application_deadline'=> $_POST['application_deadline'] ?? date('Y-m-d', strtotime('+30 days')),
            'is_featured'         => (int)(!empty($_POST['is_featured'])),
            'status'              => 'open',
        ];

        if (empty($data['job_title'])) {
            $this->flashError('Job title is required.');
            $this->redirect('company/jobs/create');
            return;
        }

        $cols = implode(',', array_keys($data));
        $phs  = implode(',', array_fill(0, count($data), '?'));
        $db->prepare("INSERT INTO job_postings ({$cols}) VALUES ({$phs})")->execute(array_values($data));
        $jobId = (int)$db->lastInsertId();

        // Job-specific eligibility
        if (!empty($_POST['job_min_cgpa'])) {
            $db->prepare("INSERT INTO job_specific_eligibility (job_id, min_cgpa, max_arrears, allowed_departments)
                          VALUES (?,?,?,?)
                          ON DUPLICATE KEY UPDATE min_cgpa=VALUES(min_cgpa),max_arrears=VALUES(max_arrears),allowed_departments=VALUES(allowed_departments)")
               ->execute([$jobId, (float)$_POST['job_min_cgpa'], (int)($_POST['job_max_arrears']??0),
                   json_encode(array_filter(explode(',', ($_POST['job_depts']??''))))]);
        }

        // Notify eligible students via background check
        $this->notifyEligibleStudents($jobId, $data['job_title'], $db);

        $this->flashSuccess('Job posted successfully!');
        $this->redirect('company/jobs');
    }

    public function jobs_edit(?string $id = null, ?string $s = null): void {
        $this->init();
        $db   = Database::connect();
        $stmt = $db->prepare("SELECT * FROM job_postings WHERE job_id=? AND company_id=?");
        $stmt->execute([$id, $this->companyId]);
        $job  = $stmt->fetch();
        if (!$job) { $this->flashError('Job not found.'); $this->redirect('company/jobs'); return; }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->jobs_update((int)$id);
            return;
        }

        $pageTitle = 'Edit: ' . $job['job_title'];
        $csrf      = $this->generateCsrf();
        $this->render('company/jobs/edit', compact('job','pageTitle','csrf'));
    }

    private function jobs_update(int $jobId): void {
        $this->verifyCsrf();
        $db  = Database::connect();
        $data= [
            'job_title'            => trim($_POST['job_title'] ?? ''),
            'job_description'      => trim($_POST['job_description'] ?? ''),
            'job_type'             => $_POST['job_type'] ?? 'Full-time',
            'total_vacancies'      => (int)($_POST['total_vacancies'] ?? 1),
            'package_ctc'          => trim($_POST['package_ctc'] ?? ''),
            'location'             => trim($_POST['location'] ?? ''),
            'required_skills'      => json_encode(array_filter(explode(',', ($_POST['required_skills']??'')))),
            'application_deadline' => $_POST['application_deadline'] ?? '',
            'status'               => $_POST['status'] ?? 'open',
            'is_featured'          => (int)(!empty($_POST['is_featured'])),
        ];
        $set = implode(', ', array_map(fn($k) => "$k=?", array_keys($data)));
        $db->prepare("UPDATE job_postings SET {$set}, updated_at=NOW() WHERE job_id=? AND company_id=?")
           ->execute([...array_values($data), $jobId, $this->companyId]);
        $this->flashSuccess('Job updated.');
        $this->redirect('company/jobs');
    }

    public function jobs_close(?string $id = null, ?string $s = null): void {
        $this->init();
        $this->verifyCsrf();
        $db = Database::connect();
        $db->prepare("UPDATE job_postings SET status='closed' WHERE job_id=? AND company_id=?")->execute([$id, $this->companyId]);
        $this->flashSuccess('Job closed.');
        $this->redirect('company/jobs');
    }

    // ══ APPLICATIONS ══
    public function applications(?string $p = null, ?string $s = null): void {
        $this->init();
        $db     = Database::connect();
        $cid    = $this->companyId;
        $jobId  = (int)($_GET['job_id'] ?? 0);
        $status = $_GET['status'] ?? '';

        $where  = "WHERE a.company_id=?";
        $params = [$cid];
        if ($jobId)  { $where .= " AND a.job_id=?"; $params[] = $jobId; }
        if ($status) { $where .= " AND a.application_status=?"; $params[] = $status; }

        $stmt = $db->prepare("SELECT a.*, s.name AS student_name, s.cgpa, s.department, s.phone AS student_phone,
            j.job_title, s.resume_path
            FROM applications a
            JOIN students s ON a.student_id=s.student_id
            JOIN job_postings j ON a.job_id=j.job_id
            {$where} ORDER BY a.applied_at DESC");
        $stmt->execute($params);
        $applications = $stmt->fetchAll();

        // Filter jobs for dropdown
        $jobsStmt = $db->prepare("SELECT job_id, job_title FROM job_postings WHERE company_id=? ORDER BY created_at DESC");
        $jobsStmt->execute([$cid]);
        $jobs = $jobsStmt->fetchAll();

        $statuses  = ['Applied','Under Review','Shortlisted','Interview Scheduled','Selected','Rejected'];
        $pageTitle = 'Applications';
        $csrf      = $this->generateCsrf();
        $this->render('company/applications/index', compact('applications','jobs','jobId','status','statuses','pageTitle','csrf'));
    }

    public function applications_view(?string $id = null, ?string $s = null): void {
        $this->init();
        $db   = Database::connect();
        $stmt = $db->prepare("SELECT a.*, s.*, j.job_title, j.required_skills
            FROM applications a
            JOIN students s ON a.student_id=s.student_id
            JOIN job_postings j ON a.job_id=j.job_id
            WHERE a.application_id=? AND a.company_id=?");
        $stmt->execute([$id, $this->companyId]);
        $app  = $stmt->fetch();
        if (!$app) { $this->flashError('Not found.'); $this->redirect('company/applications'); return; }

        // Check eligibility
        $eligibility = EligibilityEngine::check($app, $this->companyId, $app['job_id']);

        // Skills comparison
        $reqSkills = json_decode($app['required_skills'] ?? '[]', true) ?: [];
        $skillStmt = $db->prepare("SELECT skill_name FROM student_skills WHERE student_id=?");
        $skillStmt->execute([$app['student_id']]);
        $studentSkills = array_column($skillStmt->fetchAll(), 'skill_name');

        $pageTitle = 'Application: ' . $app['student_name'] ?? '';
        $csrf      = $this->generateCsrf();
        $this->render('company/applications/view', compact('app','eligibility','reqSkills','studentSkills','pageTitle','csrf'));
    }

    public function applications_update_status(?string $id = null, ?string $s = null): void {
        $this->init();
        $this->verifyCsrf();
        $db     = Database::connect();
        $status = $_POST['status'] ?? '';
        $notes  = trim($_POST['notes'] ?? '');

        // Get current
        $stmt = $db->prepare("SELECT * FROM applications WHERE application_id=? AND company_id=?");
        $stmt->execute([$id, $this->companyId]);
        $app  = $stmt->fetch();
        if (!$app) { $this->json(['success'=>false,'message'=>'Not found'], 404); return; }

        $db->prepare("UPDATE applications SET application_status=?, updated_at=NOW() WHERE application_id=?")->execute([$status, $id]);
        $db->prepare("INSERT INTO application_status_history (application_id,old_status,new_status,changed_by_type,changed_by_id,comments)
                      VALUES (?,?,?,?,?,?)")->execute([$id, $app['application_status'], $status, 'company', $this->companyId, $notes]);

        // Notify student
        $studentStmt = $db->prepare("SELECT name, email FROM students WHERE student_id=?");
        $studentStmt->execute([$app['student_id']]);
        $student = $studentStmt->fetch();
        if ($student) {
            $this->notify($app['student_id'], 'student', 'Application Status Updated',
                "Your application status changed to: {$status}", 'application', '/placement/student/applications/' . $id);

            if ($status === 'Selected') {
                EmailService::queue($student['email'], $student['name'], 'Congratulations! You are Selected', 'selected', [
                    'name' => $student['name'], 'status' => $status,
                ]);
                BadgeEngine::award($app['student_id'], 'Hired', null, null, null, null);
            } elseif ($status === 'Rejected') {
                EmailService::queue($student['email'], $student['name'], 'Application Update', 'rejected', [
                    'name' => $student['name'], 'status' => $status,
                ]);
            } else {
                EmailService::queue($student['email'], $student['name'], 'Application Status Updated: ' . $status, 'status_changed', [
                    'name'=>$student['name'],'status'=>$status,'notes'=>$notes,
                ]);
            }
        }

        $this->flashSuccess("Status updated to: {$status}");
        $this->redirect("company/applications/{$id}");
    }

    // ══ INTERVIEWS ══
    public function interviews(?string $p = null, ?string $s = null): void {
        $this->init();
        $db   = Database::connect();
        $stmt = $db->prepare("SELECT i.*, s.name AS student_name, j.job_title
            FROM interviews i JOIN students s ON i.student_id=s.student_id JOIN job_postings j ON i.application_id=j.job_id
            WHERE i.company_id=? ORDER BY i.interview_date DESC, i.interview_time DESC");
        $stmt->execute([$this->companyId]);
        $interviews = $stmt->fetchAll();
        $pageTitle  = 'Interviews';
        $csrf       = $this->generateCsrf();
        $this->render('company/interviews/index', compact('interviews','pageTitle','csrf'));
    }

    public function interviews_schedule(?string $p = null, ?string $s = null): void {
        $this->init();
        $appId = (int)($_GET['app_id'] ?? $_POST['application_id'] ?? 0);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $db   = Database::connect();
            $stmt = $db->prepare("SELECT * FROM applications WHERE application_id=? AND company_id=?");
            $stmt->execute([$appId, $this->companyId]);
            $app  = $stmt->fetch();
            if (!$app) { $this->flashError('Application not found.'); $this->redirect('company/applications'); return; }

            $data = [
                'application_id'   => $appId,
                'student_id'       => $app['student_id'],
                'company_id'       => $this->companyId,
                'interview_date'   => $_POST['interview_date'] ?? '',
                'interview_time'   => $_POST['interview_time'] ?? '',
                'interview_mode'   => $_POST['interview_mode'] ?? 'Online',
                'interview_location'=> trim($_POST['interview_location'] ?? ''),
                'meeting_link'     => trim($_POST['meeting_link'] ?? ''),
                'interviewer_name' => trim($_POST['interviewer_name'] ?? ''),
                'round_number'     => (int)($_POST['round_number'] ?? 1),
                'round_type'       => $_POST['round_type'] ?? 'Technical',
                'instructions'     => trim($_POST['instructions'] ?? ''),
            ];
            $db->prepare("INSERT INTO interviews (" . implode(',', array_keys($data)) . ") VALUES (" . implode(',', array_fill(0, count($data), '?')) . ")")->execute(array_values($data));

            // Update application status
            $db->prepare("UPDATE applications SET application_status='Interview Scheduled' WHERE application_id=?")->execute([$appId]);

            // Notify student
            $sStmt = $db->prepare("SELECT name, email FROM students WHERE student_id=?");
            $sStmt->execute([$app['student_id']]);
            $st = $sStmt->fetch();
            if ($st) {
                $this->notify($app['student_id'], 'student', '📅 Interview Scheduled', "Interview on {$data['interview_date']} at {$data['interview_time']}", 'interview', '/placement/student/interviews');
                EmailService::queue($st['email'], $st['name'], 'Interview Scheduled', 'interview_scheduled_student', array_merge($data, ['name'=>$st['name']]));
            }

            $this->flashSuccess('Interview scheduled successfully.');
            $this->redirect('company/interviews');
            return;
        }

        // GET: load application for form
        $db   = Database::connect();
        $stmt = $db->prepare("SELECT a.*, s.name AS student_name FROM applications a JOIN students s ON a.student_id=s.student_id WHERE a.application_id=? AND a.company_id=?");
        $stmt->execute([$appId, $this->companyId]);
        $app  = $stmt->fetch();
        $pageTitle = 'Schedule Interview';
        $csrf      = $this->generateCsrf();
        $this->render('company/interviews/schedule', compact('app','pageTitle','csrf'));
    }

    // ══ OFFERS ══
    public function offers(?string $p = null, ?string $s = null): void {
        $this->init();
        $db   = Database::connect();
        $stmt = $db->prepare("SELECT ol.*, s.name AS student_name, s.email AS student_email, p.package, p.joining_date
            FROM offer_letters ol JOIN placements p ON ol.placement_id=p.placement_id JOIN students s ON ol.student_id=s.student_id
            WHERE ol.company_id=? ORDER BY ol.uploaded_at DESC");
        $stmt->execute([$this->companyId]);
        $offers    = $stmt->fetchAll();
        $pageTitle = 'Offer Letters';
        $csrf      = $this->generateCsrf();
        $this->render('company/offers/index', compact('offers','pageTitle','csrf'));
    }

    public function offers_upload(?string $p = null, ?string $s = null): void {
        $this->init();
        $this->verifyCsrf();
        $db    = Database::connect();
        $appId = (int)($_POST['application_id'] ?? 0);

        $stmt  = $db->prepare("SELECT * FROM applications WHERE application_id=? AND company_id=?");
        $stmt->execute([$appId, $this->companyId]);
        $app   = $stmt->fetch();
        if (!$app) { $this->flashError('Application not found.'); $this->redirect('company/offers'); return; }

        if (empty($_FILES['offer_letter']['name'])) {
            $this->flashError('Please upload the offer letter PDF.'); $this->redirect('company/offers'); return;
        }

        $upload = FileUploader::upload($_FILES['offer_letter'], 'offer_letter', 'offer_letters');
        if (!$upload['success']) { $this->flashError($upload['error']); $this->redirect('company/offers'); return; }

        // Create/update placement record
        $pkg       = (float)($_POST['package'] ?? 0);
        $joining   = $_POST['joining_date'] ?? date('Y-m-d', strtotime('+30 days'));
        $plStmt    = $db->prepare("SELECT placement_id FROM placements WHERE student_id=?");
        $plStmt->execute([$app['student_id']]);
        $existing  = $plStmt->fetchColumn();

        if ($existing) {
            $db->prepare("UPDATE placements SET package=?,joining_date=?,offer_letter_path=?,status='Pending' WHERE placement_id=?")->execute([$pkg,$joining,$upload['path'],$existing]);
            $placementId = (int)$existing;
        } else {
            $db->prepare("INSERT INTO placements (student_id,company_id,job_id,package,joining_date,offer_letter_path)
                          VALUES (?,?,?,?,?,?)")->execute([$app['student_id'],$this->companyId,$app['job_id'],$pkg,$joining,$upload['path']]);
            $placementId = (int)$db->lastInsertId();
        }

        $db->prepare("INSERT INTO offer_letters (placement_id,student_id,company_id,offer_letter_path) VALUES (?,?,?,?)")
           ->execute([$placementId,$app['student_id'],$this->companyId,$upload['path']]);

        // Notify student
        $sStmt = $db->prepare("SELECT name, email FROM students WHERE student_id=?");
        $sStmt->execute([$app['student_id']]);
        $st    = $sStmt->fetch();
        if ($st) {
            EmailService::queue($st['email'], $st['name'], 'Offer Letter Received', 'offer_letter', [
                'name'=>$st['name'],'package'=>$pkg,'joining_date'=>$joining,
            ]);
            $this->notify($app['student_id'], 'student', '🎉 Offer Letter Received!', "Your offer letter has been uploaded. Package: ₹" . number_format($pkg), 'application', '/placement/student/applications');
        }

        $this->flashSuccess('Offer letter uploaded and student notified.');
        $this->redirect('company/offers');
    }

    // ══ ANALYTICS ══
    public function analytics(?string $p = null, ?string $s = null): void {
        $this->init();
        $db  = Database::connect();
        $cid = $this->companyId;

        $appsByStatus = $db->prepare("SELECT application_status, COUNT(*) AS cnt FROM applications WHERE company_id=? GROUP BY application_status");
        $appsByStatus->execute([$cid]);

        $appsByJob = $db->prepare("SELECT j.job_title, COUNT(*) AS cnt FROM applications a JOIN job_postings j ON a.job_id=j.job_id WHERE a.company_id=? GROUP BY a.job_id ORDER BY cnt DESC");
        $appsByJob->execute([$cid]);

        $monthly = $db->prepare("SELECT DATE_FORMAT(applied_at,'%b') AS mon, COUNT(*) AS cnt FROM applications WHERE company_id=? AND applied_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH) GROUP BY DATE_FORMAT(applied_at,'%Y-%m') ORDER BY applied_at");
        $monthly->execute([$cid]);

        $pageTitle = 'Recruitment Analytics';
        $this->render('company/analytics', [
            'appsByStatus' => $appsByStatus->fetchAll(),
            'appsByJob'    => $appsByJob->fetchAll(),
            'monthly'      => $monthly->fetchAll(),
            'pageTitle'    => $pageTitle,
        ]);
    }

    // ── Private helpers ──
    private function notifyEligibleStudents(int $jobId, string $jobTitle, PDO $db): void {
        $company  = $db->prepare("SELECT * FROM companies WHERE company_id=?")->execute([$this->companyId]) ? null : null;
        $cStmt    = $db->prepare("SELECT * FROM companies WHERE company_id=?");
        $cStmt->execute([$this->companyId]);
        $company  = $cStmt->fetch();

        $students = $db->query("SELECT * FROM students WHERE status='active' AND is_placed=0")->fetchAll();
        $count    = 0;
        foreach ($students as $stu) {
            $check = EligibilityEngine::check($stu, $this->companyId, $jobId);
            if ($check['eligible'] && $count < 200) {
                EmailService::queue($stu['email'], $stu['name'], "New Job: {$jobTitle} at {$company['name']}", 'job_posted_eligible', [
                    'name' => $stu['name'], 'job_title' => $jobTitle, 'company' => $company['name'], 'job_id' => $jobId,
                ], null, 10); // low priority
                $count++;
            }
        }
    }
}

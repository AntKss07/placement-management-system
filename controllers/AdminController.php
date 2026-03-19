<?php
// ─────────────────────────────────────────────────────────
// ADMIN CONTROLLER — Dashboard, Companies, Students, Jobs,
//                   Applications, Reports, Announcements, Settings
// ─────────────────────────────────────────────────────────
class AdminController extends Controller {

    public function index(?string $p = null, ?string $s = null): void {
        $this->redirect('admin/dashboard');
    }

    // ═══ DASHBOARD ═══
    public function dashboard(?string $p = null, ?string $s = null): void {
        $this->requireRole('admin');
        $db = Database::connect();

        $stats = [
            'total_students'   => $db->query("SELECT COUNT(*) FROM students WHERE status = 'active'")->fetchColumn(),
            'total_companies'  => $db->query("SELECT COUNT(*) FROM companies WHERE status = 'active'")->fetchColumn(),
            'total_jobs'       => $db->query("SELECT COUNT(*) FROM job_postings WHERE status = 'open'")->fetchColumn(),
            'total_placed'     => $db->query("SELECT COUNT(*) FROM students WHERE is_placed = 1")->fetchColumn(),
            'total_apps'       => $db->query("SELECT COUNT(*) FROM applications")->fetchColumn(),
            'pending_apps'     => $db->query("SELECT COUNT(*) FROM applications WHERE application_status = 'Applied'")->fetchColumn(),
            'interviews_today' => $db->query("SELECT COUNT(*) FROM interviews WHERE interview_date = CURDATE() AND status = 'Scheduled'")->fetchColumn(),
            'this_month_placed'=> $db->query("SELECT COUNT(*) FROM placements WHERE MONTH(placed_at)=MONTH(NOW()) AND YEAR(placed_at)=YEAR(NOW())")->fetchColumn(),
        ];

        // Placement rate
        $activeStudents = max(1, (int)$stats['total_students']);
        $stats['placement_rate'] = round(($stats['total_placed'] / $activeStudents) * 100, 1);

        // Monthly placements (last 6 months) for chart
        $monthlyPlacements = $db->query("
            SELECT DATE_FORMAT(placed_at,'%b %Y') AS month, COUNT(*) AS cnt
            FROM placements
            WHERE placed_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
            GROUP BY DATE_FORMAT(placed_at,'%Y-%m')
            ORDER BY placed_at
        ")->fetchAll();

        // Top departments by placement
        $deptStats = $db->query("
            SELECT s.department, COUNT(*) AS placed
            FROM students s WHERE s.is_placed = 1
            GROUP BY s.department ORDER BY placed DESC LIMIT 6
        ")->fetchAll();

        // Recent applications
        $recentApps = $db->query("
            SELECT a.*, s.name AS student_name, s.department, j.job_title, c.name AS company_name
            FROM applications a
            JOIN students s ON a.student_id = s.student_id
            JOIN job_postings j ON a.job_id = j.job_id
            JOIN companies c ON a.company_id = c.company_id
            ORDER BY a.applied_at DESC LIMIT 8
        ")->fetchAll();

        // Recent announcements
        $recentAnnouncements = $db->query("
            SELECT * FROM announcements ORDER BY created_at DESC LIMIT 5
        ")->fetchAll();

        $pageTitle = 'Admin Dashboard';
        $this->render('admin/dashboard', compact('stats','monthlyPlacements','deptStats','recentApps','recentAnnouncements','pageTitle'));
    }

    // ═══ COMPANIES ═══
    public function companies(?string $p = null, ?string $s = null): void {
        $this->requireRole('admin');
        $db   = Database::connect();
        $page = max(1, (int)($_GET['page'] ?? 1));
        $q    = trim($_GET['q'] ?? '');

        $where  = $q ? "name LIKE ? OR hr_email LIKE ? OR industry LIKE ?" : '';
        $params = $q ? ["%$q%", "%$q%", "%$q%"] : [];

        $stmt  = $db->prepare("SELECT c.*, 
            (SELECT COUNT(*) FROM job_postings j WHERE j.company_id = c.company_id AND j.status='open') AS open_jobs,
            (SELECT COUNT(*) FROM students s WHERE s.is_placed=1 AND EXISTS(SELECT 1 FROM placements p WHERE p.student_id=s.student_id AND p.company_id=c.company_id)) AS placed_count
            FROM companies c" . ($where ? " WHERE $where" : '') . " ORDER BY c.created_at DESC LIMIT 15 OFFSET " . (($page-1)*15));
        $stmt->execute($params);
        $companies = $stmt->fetchAll();
        $total     = (int)$db->prepare("SELECT COUNT(*) FROM companies" . ($where ? " WHERE $where" : ''))->execute($params) ? 0 : 0;

        $countStmt = $db->prepare("SELECT COUNT(*) FROM companies" . ($where ? " WHERE $where" : ''));
        $countStmt->execute($params);
        $total    = (int)$countStmt->fetchColumn();
        $pages    = (int)ceil($total / 15);

        $pageTitle = 'Manage Companies';
        $this->render('admin/companies/index', compact('companies','page','pages','total','q','pageTitle'));
    }

    public function companies_add(?string $p = null, ?string $s = null): void {
        $this->requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->companies_store();
            return;
        }
        $pageTitle = 'Add Company';
        $csrf      = $this->generateCsrf();
        $this->render('admin/companies/add', compact('pageTitle','csrf'));
    }

    private function companies_store(): void {
        $this->verifyCsrf();
        $db = Database::connect();

        $data = [
            'name'          => trim($_POST['name'] ?? ''),
            'industry'      => trim($_POST['industry'] ?? ''),
            'description'   => trim($_POST['description'] ?? ''),
            'address'       => trim($_POST['address'] ?? ''),
            'city'          => trim($_POST['city'] ?? ''),
            'state'         => trim($_POST['state'] ?? ''),
            'website'       => trim($_POST['website'] ?? ''),
            'hr_name'       => trim($_POST['hr_name'] ?? ''),
            'hr_email'      => trim($_POST['hr_email'] ?? ''),
            'hr_password'   => password_hash($_POST['hr_password'] ?? 'Company@123', PASSWORD_BCRYPT, ['cost'=>12]),
            'hr_phone'      => trim($_POST['hr_phone'] ?? ''),
            'founded_year'  => (int)($_POST['founded_year'] ?? 0) ?: null,
            'employee_count'=> trim($_POST['employee_count'] ?? ''),
            'latitude'      => trim($_POST['latitude'] ?? ''),
            'longitude'     => trim($_POST['longitude'] ?? ''),
        ];

        if (empty($data['name']) || empty($data['hr_email'])) {
            $this->flashError('Company name and HR email are required.');
            $this->redirect('admin/companies/add');
            return;
        }

        // Logo upload
        if (!empty($_FILES['logo']['name'])) {
            $upload = FileUploader::upload($_FILES['logo'], 'logo', 'logos');
            if ($upload['success']) {
                $data['logo'] = $upload['path'];
            } else {
                $this->flashError($upload['error']);
                $this->redirect('admin/companies/add');
                return;
            }
        }

        $db->prepare("INSERT INTO companies (" . implode(',', array_keys($data)) . ")
                      VALUES (" . implode(',', array_fill(0, count($data), '?')) . ")")
           ->execute(array_values($data));

        $companyId = (int)$db->lastInsertId();

        // Save eligibility criteria
        if (!empty($_POST['min_cgpa'])) {
            $this->saveEligibility($companyId, $db);
        }

        $this->auditLog('company_created', 'companies', $companyId, [], $data);
        EmailService::queue($data['hr_email'], $data['hr_name'] ?? $data['name'],
            'Welcome to ' . SystemSetting::get('site_name', 'Placement Portal'), 'welcome_company',
            ['company_name' => $data['name'], 'hr_name' => $data['hr_name'], 'email' => $data['hr_email'], 'password' => $_POST['hr_password'] ?? 'Company@123']);

        $this->flashSuccess("Company '{$data['name']}' added successfully.");
        $this->redirect('admin/companies');
    }

    public function companies_edit(?string $id = null, ?string $s = null): void {
        $this->requireRole('admin');
        $db        = Database::connect();
        $company   = $db->prepare("SELECT * FROM companies WHERE company_id = ?")->execute([$id]) ? null : null;
        $stmt      = $db->prepare("SELECT * FROM companies WHERE company_id = ?");
        $stmt->execute([$id]);
        $company   = $stmt->fetch();
        if (!$company) { $this->flashError('Company not found.'); $this->redirect('admin/companies'); return; }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->companies_update((int)$id);
            return;
        }

        $eligStmt  = $db->prepare("SELECT * FROM company_eligibility WHERE company_id = ?");
        $eligStmt->execute([$id]);
        $eligibility = $eligStmt->fetch() ?: [];

        $pageTitle = 'Edit Company: ' . $company['name'];
        $csrf      = $this->generateCsrf();
        $this->render('admin/companies/edit', compact('company','eligibility','pageTitle','csrf'));
    }

    private function companies_update(int $id): void {
        $this->verifyCsrf();
        $db = Database::connect();

        $stmt = $db->prepare("SELECT * FROM companies WHERE company_id = ?");
        $stmt->execute([$id]);
        $old = $stmt->fetch();

        $data = [
            'name'           => trim($_POST['name'] ?? ''),
            'industry'       => trim($_POST['industry'] ?? ''),
            'description'    => trim($_POST['description'] ?? ''),
            'address'        => trim($_POST['address'] ?? ''),
            'city'           => trim($_POST['city'] ?? ''),
            'state'          => trim($_POST['state'] ?? ''),
            'website'        => trim($_POST['website'] ?? ''),
            'hr_name'        => trim($_POST['hr_name'] ?? ''),
            'hr_phone'       => trim($_POST['hr_phone'] ?? ''),
            'founded_year'   => (int)($_POST['founded_year'] ?? 0) ?: null,
            'employee_count' => trim($_POST['employee_count'] ?? ''),
            'latitude'       => trim($_POST['latitude'] ?? ''),
            'longitude'      => trim($_POST['longitude'] ?? ''),
            'status'         => $_POST['status'] ?? 'active',
        ];

        // New logo
        if (!empty($_FILES['logo']['name'])) {
            $upload = FileUploader::upload($_FILES['logo'], 'logo', 'logos');
            if ($upload['success']) {
                if ($old['logo']) FileUploader::delete($old['logo']);
                $data['logo'] = $upload['path'];
            }
        }

        // New password
        if (!empty($_POST['hr_password'])) {
            $data['hr_password'] = password_hash($_POST['hr_password'], PASSWORD_BCRYPT, ['cost'=>12]);
        }

        $set = implode(', ', array_map(fn($k) => "$k = ?", array_keys($data)));
        $db->prepare("UPDATE companies SET $set, updated_at = NOW() WHERE company_id = ?")
           ->execute([...array_values($data), $id]);

        if (!empty($_POST['min_cgpa'])) {
            $this->saveEligibility($id, $db);
        }

        $this->auditLog('company_updated', 'companies', $id, $old, $data);
        $this->flashSuccess('Company updated successfully.');
        $this->redirect('admin/companies');
    }

    public function companies_view(?string $id = null, ?string $s = null): void {
        $this->requireRole('admin');
        $db   = Database::connect();
        $stmt = $db->prepare("SELECT * FROM companies WHERE company_id = ?");
        $stmt->execute([$id]);
        $company = $stmt->fetch();
        if (!$company) { $this->flashError('Company not found.'); $this->redirect('admin/companies'); return; }

        $eligStmt = $db->prepare("SELECT * FROM company_eligibility WHERE company_id = ?");
        $eligStmt->execute([$id]);
        $eligibility = $eligStmt->fetch() ?: [];

        $jobsStmt = $db->prepare("SELECT * FROM job_postings WHERE company_id = ? ORDER BY created_at DESC");
        $jobsStmt->execute([$id]);
        $jobs = $jobsStmt->fetchAll();

        $placedStmt = $db->prepare("SELECT COUNT(*) FROM placements WHERE company_id = ?");
        $placedStmt->execute([$id]);
        $placedCount = $placedStmt->fetchColumn();

        $pageTitle = $company['name'] . ' — Details';
        $csrf      = $this->generateCsrf();
        $this->render('admin/companies/view', compact('company','eligibility','jobs','placedCount','pageTitle','csrf'));
    }

    public function companies_delete(?string $id = null, ?string $s = null): void {
        $this->requireRole('admin');
        $this->verifyCsrf();
        $db = Database::connect();
        $db->prepare("DELETE FROM companies WHERE company_id = ?")->execute([$id]);
        $this->auditLog('company_deleted', 'companies', (int)$id);
        $this->flashSuccess('Company deleted.');
        $this->redirect('admin/companies');
    }

    // ═══ STUDENTS ═══
    public function students(?string $p = null, ?string $s = null): void {
        $this->requireRole('admin');
        $db   = Database::connect();
        $page = max(1, (int)($_GET['page'] ?? 1));
        $q    = trim($_GET['q'] ?? '');
        $dept = trim($_GET['dept'] ?? '');

        $where  = [];
        $params = [];
        if ($q) {
            $where[] = "(name LIKE ? OR email LIKE ? OR roll_no LIKE ?)";
            $params  = array_merge($params, ["%$q%", "%$q%", "%$q%"]);
        }
        if ($dept) { $where[] = "department = ?"; $params[] = $dept; }

        $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
        $offset   = ($page - 1) * 15;

        $stmt = $db->prepare("SELECT * FROM students{$whereSql} ORDER BY created_at DESC LIMIT 15 OFFSET {$offset}");
        $stmt->execute($params);
        $students = $stmt->fetchAll();

        $cntStmt = $db->prepare("SELECT COUNT(*) FROM students{$whereSql}");
        $cntStmt->execute($params);
        $total = (int)$cntStmt->fetchColumn();
        $pages = (int)ceil($total / 15);

        $departments = ['CSE','IT','ECE','EEE','MECH','CIVIL','AIDS','AIML','OTHER'];
        $pageTitle   = 'Manage Students';
        $csrf        = $this->generateCsrf();
        $this->render('admin/students/index', compact('students','page','pages','total','q','dept','departments','pageTitle','csrf'));
    }

    public function students_add(?string $p = null, ?string $s = null): void {
        $this->requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->students_store();
            return;
        }
        $pageTitle = 'Add Student';
        $csrf      = $this->generateCsrf();
        $departments = ['CSE','IT','ECE','EEE','MECH','CIVIL','AIDS','AIML','OTHER'];
        $this->render('admin/students/add', compact('pageTitle','csrf','departments'));
    }

    private function students_store(): void {
        $this->verifyCsrf();
        $db   = Database::connect();
        $data = [
            'roll_no'            => trim($_POST['roll_no'] ?? ''),
            'name'               => trim($_POST['name'] ?? ''),
            'email'              => trim($_POST['email'] ?? ''),
            'password'           => password_hash($_POST['password'] ?? 'Student@123', PASSWORD_BCRYPT, ['cost'=>12]),
            'phone'              => trim($_POST['phone'] ?? ''),
            'dob'                => $_POST['dob'] ?? null,
            'gender'             => $_POST['gender'] ?? null,
            'department'         => $_POST['department'] ?? null,
            'tenth_percentage'   => (float)($_POST['tenth'] ?? 0),
            'twelfth_percentage' => (float)($_POST['twelfth'] ?? 0),
            'cgpa'               => (float)($_POST['cgpa'] ?? 0),
            'current_arrears'    => (int)($_POST['current_arrears'] ?? 0),
            'history_of_arrears' => (int)($_POST['history_arrears'] ?? 0),
        ];

        if (empty($data['roll_no']) || empty($data['name']) || empty($data['email'])) {
            $this->flashError('Roll No, Name, and Email are required.');
            $this->redirect('admin/students/add');
            return;
        }

        // Photo upload
        if (!empty($_FILES['photo']['name'])) {
            $upload = FileUploader::upload($_FILES['photo'], 'photo', 'photos');
            if ($upload['success']) $data['photo'] = $upload['path'];
        }

        $cols = implode(',', array_keys($data));
        $phs  = implode(',', array_fill(0, count($data), '?'));
        $db->prepare("INSERT INTO students ({$cols}) VALUES ({$phs})")->execute(array_values($data));
        $sid = (int)$db->lastInsertId();

        // Send welcome email
        $rawPass = $_POST['password'] ?? 'Student@123';
        EmailService::queue($data['email'], $data['name'], 'Welcome to Placement Portal', 'welcome_student', [
            'name' => $data['name'], 'email' => $data['email'], 'password' => $rawPass, 'roll_no' => $data['roll_no'],
        ]);

        $this->auditLog('student_created', 'students', $sid, [], $data);
        $this->flashSuccess("Student '{$data['name']}' added successfully.");
        $this->redirect('admin/students');
    }

    public function students_view(?string $id = null, ?string $s = null): void {
        $this->requireRole('admin');
        $db   = Database::connect();
        $stmt = $db->prepare("SELECT * FROM students WHERE student_id = ?");
        $stmt->execute([$id]);
        $student = $stmt->fetch();
        if (!$student) { $this->flashError('Student not found.'); $this->redirect('admin/students'); return; }

        $stmt2 = $db->prepare("SELECT a.*, j.job_title, c.name AS company_name
            FROM applications a JOIN job_postings j ON a.job_id=j.job_id JOIN companies c ON a.company_id=c.company_id
            WHERE a.student_id = ? ORDER BY a.applied_at DESC");
        $stmt2->execute([$id]);
        $applications = $stmt2->fetchAll();

        $badgeStmt = $db->prepare("SELECT * FROM student_achievements WHERE student_id = ? ORDER BY earned_at DESC");
        $badgeStmt->execute([$id]);
        $badges = $badgeStmt->fetchAll();

        $skillStmt = $db->prepare("SELECT * FROM student_skills WHERE student_id = ?");
        $skillStmt->execute([$id]);
        $skills = $skillStmt->fetchAll();

        $pageTitle = $student['name'] . ' — Profile';
        $this->render('admin/students/view', compact('student','applications','badges','skills','pageTitle'));
    }

    public function students_edit(?string $id = null, ?string $s = null): void {
        $this->requireRole('admin');
        $db   = Database::connect();
        $stmt = $db->prepare("SELECT * FROM students WHERE student_id = ?");
        $stmt->execute([$id]);
        $student = $stmt->fetch();
        if (!$student) { $this->flashError('Student not found.'); $this->redirect('admin/students'); return; }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->students_update((int)$id, $student);
            return;
        }
        $departments = ['CSE','IT','ECE','EEE','MECH','CIVIL','AIDS','AIML','OTHER'];
        $pageTitle   = 'Edit Student: ' . $student['name'];
        $csrf        = $this->generateCsrf();
        $this->render('admin/students/edit', compact('student','departments','pageTitle','csrf'));
    }

    private function students_update(int $id, array $old): void {
        $this->verifyCsrf();
        $db   = Database::connect();
        $data = [
            'name'               => trim($_POST['name'] ?? ''),
            'email'              => trim($_POST['email'] ?? ''),
            'phone'              => trim($_POST['phone'] ?? ''),
            'dob'                => $_POST['dob'] ?? null,
            'gender'             => $_POST['gender'] ?? null,
            'department'         => $_POST['department'] ?? null,
            'tenth_percentage'   => (float)($_POST['tenth'] ?? 0),
            'twelfth_percentage' => (float)($_POST['twelfth'] ?? 0),
            'cgpa'               => (float)($_POST['cgpa'] ?? 0),
            'current_arrears'    => (int)($_POST['current_arrears'] ?? 0),
            'history_of_arrears' => (int)($_POST['history_arrears'] ?? 0),
            'status'             => $_POST['status'] ?? 'active',
            'verification_status'=> $_POST['verification_status'] ?? 'pending',
        ];

        if (!empty($_FILES['photo']['name'])) {
            $upload = FileUploader::upload($_FILES['photo'], 'photo', 'photos');
            if ($upload['success']) {
                if ($old['photo']) FileUploader::delete($old['photo']);
                $data['photo'] = $upload['path'];
            }
        }

        if (!empty($_POST['password'])) {
            $data['password'] = password_hash($_POST['password'], PASSWORD_BCRYPT, ['cost'=>12]);
        }

        $set = implode(', ', array_map(fn($k) => "$k = ?", array_keys($data)));
        $db->prepare("UPDATE students SET $set, updated_at = NOW() WHERE student_id = ?")->execute([...array_values($data), $id]);

        $this->auditLog('student_updated', 'students', $id, $old, $data);
        $this->flashSuccess('Student updated.');
        $this->redirect('admin/students');
    }

    public function students_toggle_status(?string $id = null, ?string $s = null): void {
        $this->requireRole('admin');
        $this->verifyCsrf();
        $db   = Database::connect();
        $stmt = $db->prepare("SELECT status FROM students WHERE student_id = ?");
        $stmt->execute([$id]);
        $curr = $stmt->fetchColumn();
        $next = ($curr === 'active') ? 'inactive' : 'active';
        $db->prepare("UPDATE students SET status = ? WHERE student_id = ?")->execute([$next, $id]);
        $this->flashSuccess("Student status changed to {$next}.");
        $this->redirect('admin/students');
    }

    // ═══ JOBS ═══
    public function jobs(?string $p = null, ?string $s = null): void {
        $this->requireRole('admin');
        $db   = Database::connect();
        $page = max(1, (int)($_GET['page'] ?? 1));
        $q    = trim($_GET['q'] ?? '');

        $whereSql = $q ? "WHERE j.job_title LIKE ? OR c.name LIKE ?" : '';
        $params   = $q ? ["%$q%", "%$q%"] : [];
        $offset   = ($page - 1) * 15;

        $stmt = $db->prepare("SELECT j.*, c.name AS company_name 
            FROM job_postings j JOIN companies c ON j.company_id = c.company_id
            {$whereSql} ORDER BY j.created_at DESC LIMIT 15 OFFSET {$offset}");
        $stmt->execute($params);
        $jobs = $stmt->fetchAll();

        $cntStmt = $db->prepare("SELECT COUNT(*) FROM job_postings j JOIN companies c ON j.company_id=c.company_id {$whereSql}");
        $cntStmt->execute($params);
        $total = (int)$cntStmt->fetchColumn();
        $pages = (int)ceil($total / 15);

        $pageTitle = 'Job Postings';
        $this->render('admin/jobs/index', compact('jobs','page','pages','total','q','pageTitle'));
    }

    public function jobs_view(?string $id = null, ?string $s = null): void {
        $this->requireRole('admin');
        $db   = Database::connect();
        $stmt = $db->prepare("SELECT j.*, c.name AS company_name, c.logo AS company_logo FROM job_postings j JOIN companies c ON j.company_id=c.company_id WHERE j.job_id = ?");
        $stmt->execute([$id]);
        $job  = $stmt->fetch();
        if (!$job) { $this->flashError('Job not found.'); $this->redirect('admin/jobs'); return; }

        $appsStmt = $db->prepare("SELECT a.*, s.name AS student_name, s.department, s.cgpa FROM applications a JOIN students s ON a.student_id=s.student_id WHERE a.job_id = ? ORDER BY a.applied_at DESC");
        $appsStmt->execute([$id]);
        $applications = $appsStmt->fetchAll();

        $pageTitle = $job['job_title'] . ' — Details';
        $csrf      = $this->generateCsrf();
        $this->render('admin/jobs/view', compact('job','applications','pageTitle','csrf'));
    }

    // ═══ APPLICATIONS ═══
    public function applications(?string $p = null, ?string $s = null): void {
        $this->requireRole('admin');
        $db     = Database::connect();
        $page   = max(1, (int)($_GET['page'] ?? 1));
        $status = trim($_GET['status'] ?? '');

        $where  = $status ? "WHERE a.application_status = ?" : '';
        $params = $status ? [$status] : [];
        $offset = ($page - 1) * 15;

        $stmt = $db->prepare("SELECT a.*, s.name AS student_name, s.department, j.job_title, c.name AS company_name
            FROM applications a
            JOIN students s ON a.student_id = s.student_id
            JOIN job_postings j ON a.job_id = j.job_id
            JOIN companies c ON a.company_id = c.company_id
            {$where} ORDER BY a.applied_at DESC LIMIT 15 OFFSET {$offset}");
        $stmt->execute($params);
        $applications = $stmt->fetchAll();

        $cntStmt = $db->prepare("SELECT COUNT(*) FROM applications a {$where}");
        $cntStmt->execute($params);
        $total  = (int)$cntStmt->fetchColumn();
        $pages  = (int)ceil($total / 15);

        $statuses  = ['Applied','Under Review','Shortlisted','Interview Scheduled','Selected','Rejected','Offer Received','Accepted'];
        $pageTitle = 'All Applications';
        $this->render('admin/applications/index', compact('applications','page','pages','total','status','statuses','pageTitle'));
    }

    public function applications_view(?string $id = null, ?string $s = null): void {
        $this->requireRole('admin');
        $db   = Database::connect();
        $stmt = $db->prepare("SELECT a.*, s.name AS student_name, s.email AS student_email, s.cgpa, s.department, j.job_title, c.name AS company_name
            FROM applications a JOIN students s ON a.student_id=s.student_id JOIN job_postings j ON a.job_id=j.job_id JOIN companies c ON a.company_id=c.company_id
            WHERE a.application_id = ?");
        $stmt->execute([$id]);
        $app  = $stmt->fetch();
        if (!$app) { $this->flashError('Application not found.'); $this->redirect('admin/applications'); return; }

        $histStmt = $db->prepare("SELECT * FROM application_status_history WHERE application_id = ? ORDER BY changed_at DESC");
        $histStmt->execute([$id]);
        $history = $histStmt->fetchAll();

        $pageTitle = 'Application #' . $id;
        $this->render('admin/applications/view', compact('app','history','pageTitle'));
    }

    // ═══ REPORTS ═══
    public function reports(?string $p = null, ?string $s = null): void {
        $this->requireRole('admin');
        $db   = Database::connect();

        // Summary stats
        $placedByDept = $db->query("SELECT s.department, COUNT(*) AS placed, AVG(p.package) AS avg_pkg
            FROM placements p JOIN students s ON p.student_id=s.student_id
            GROUP BY s.department ORDER BY placed DESC")->fetchAll();

        $placedByCompany = $db->query("SELECT c.name AS company, COUNT(*) AS count, MAX(p.package) AS max_pkg
            FROM placements p JOIN companies c ON p.company_id=c.company_id
            GROUP BY c.company_id ORDER BY count DESC LIMIT 10")->fetchAll();

        $monthlyTrend = $db->query("SELECT DATE_FORMAT(placed_at,'%b %Y') AS month, COUNT(*) AS cnt, AVG(package) AS avg_pkg
            FROM placements WHERE placed_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            GROUP BY DATE_FORMAT(placed_at,'%Y-%m') ORDER BY placed_at")->fetchAll();

        $pageTitle = 'Placement Reports';
        $csrf      = $this->generateCsrf();
        $this->render('admin/reports/index', compact('placedByDept','placedByCompany','monthlyTrend','pageTitle','csrf'));
    }

    public function reports_export(?string $type = null, ?string $s = null): void {
        $this->requireRole('admin');
        $db     = Database::connect();
        $format = $_GET['format'] ?? 'pdf';

        $rows    = $db->query("SELECT s.name, s.roll_no, s.department, c.name AS company, p.package, p.joining_date, p.status
            FROM placements p JOIN students s ON p.student_id=s.student_id JOIN companies c ON p.company_id=c.company_id
            ORDER BY p.placed_at DESC")->fetchAll();
        $headers = ['Student Name','Roll No','Department','Company','Package (₹)','Joining Date','Status'];

        if ($format === 'excel') {
            require_once APP_ROOT . '/utils/ExcelExporter.php';
            ExcelExporter::export($headers, $rows, 'Placement_Report_' . date('Y-m-d'));
        } else {
            require_once APP_ROOT . '/utils/PdfGenerator.php';
            PdfGenerator::generateReport($rows, 'Placement Report — ' . date('d M Y'), 'placement_report', $headers);
        }
    }

    // ═══ ANNOUNCEMENTS ═══
    public function announcements(?string $p = null, ?string $s = null): void {
        $this->requireRole('admin');
        $db  = Database::connect();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->announcements_store();
            return;
        }
        $announcements = $db->query("SELECT * FROM announcements ORDER BY created_at DESC")->fetchAll();
        $pageTitle     = 'Announcements';
        $csrf          = $this->generateCsrf();
        $this->render('admin/announcements/index', compact('announcements','pageTitle','csrf'));
    }

    private function announcements_store(): void {
        $this->verifyCsrf();
        $db   = Database::connect();
        $data = [
            'title'             => trim($_POST['title'] ?? ''),
            'content'           => trim($_POST['content'] ?? ''),
            'target_audience'   => $_POST['target_audience'] ?? 'all',
            'target_department' => trim($_POST['target_department'] ?? ''),
            'priority'          => $_POST['priority'] ?? 'normal',
            'created_by'        => $_SESSION['user']['id'],
            'expires_at'        => !empty($_POST['expires_at']) ? $_POST['expires_at'] : null,
        ];
        $db->prepare("INSERT INTO announcements (title,content,target_audience,target_department,priority,created_by,expires_at)
                      VALUES (?,?,?,?,?,?,?)")->execute(array_values($data));
        $this->flashSuccess('Announcement posted.');
        $this->redirect('admin/announcements');
    }

    // ═══ SETTINGS ═══
    public function settings(?string $p = null, ?string $s = null): void {
        $this->requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->settings_update();
            return;
        }
        $settings  = SystemSetting::getAll();
        $pageTitle = 'System Settings';
        $csrf      = $this->generateCsrf();
        $this->render('admin/settings', compact('settings','pageTitle','csrf'));
    }

    private function settings_update(): void {
        $this->verifyCsrf();
        $allowed = ['site_name','college_name','college_address','session_timeout_mins','max_resume_size_mb',
                    'email_notifications','waitlist_enabled','placement_year','google_maps_key',
                    'smtp_host','smtp_port','smtp_user','smtp_pass','smtp_from_name'];

        foreach ($allowed as $key) {
            if (isset($_POST[$key])) {
                SystemSetting::set($key, trim($_POST[$key]));
            }
        }
        $this->flashSuccess('Settings saved successfully.');
        $this->redirect('admin/settings');
    }

    // ═══ AUDIT LOGS ═══
    public function audit_logs(?string $p = null, ?string $s = null): void {
        $this->requireRole('admin');
        $db   = Database::connect();
        $page = max(1, (int)($_GET['page'] ?? 1));
        $stmt = $db->prepare("SELECT * FROM user_activity_logs ORDER BY created_at DESC LIMIT 50 OFFSET ?");
        $stmt->execute([($page-1)*50]);
        $logs     = $stmt->fetchAll();
        $pageTitle= 'Audit Logs';
        $this->render('admin/audit_logs', compact('logs','page','pageTitle'));
    }

    // ═══ Private helpers ═══
    private function saveEligibility(int $companyId, PDO $db): void {
        $elig = [
            'company_id'          => $companyId,
            'min_10th'            => (float)($_POST['min_10th'] ?? 0),
            'min_12th'            => (float)($_POST['min_12th'] ?? 0),
            'min_cgpa'            => (float)($_POST['min_cgpa'] ?? 0),
            'max_arrears'         => (int)($_POST['max_arrears'] ?? 0),
            'allowed_departments' => json_encode(array_filter(explode(',', ($_POST['allowed_departments'] ?? '')))),
            'min_age'             => (int)($_POST['min_age'] ?? 18),
            'max_age'             => (int)($_POST['max_age'] ?? 30),
            'gap_years_allowed'   => (int)($_POST['gap_years_allowed'] ?? 0),
            'other_requirements'  => trim($_POST['other_requirements'] ?? ''),
        ];
        $db->prepare("INSERT INTO company_eligibility (company_id,min_10th,min_12th,min_cgpa,max_arrears,allowed_departments,min_age,max_age,gap_years_allowed,other_requirements)
                      VALUES (?,?,?,?,?,?,?,?,?,?)
                      ON DUPLICATE KEY UPDATE min_10th=VALUES(min_10th),min_12th=VALUES(min_12th),min_cgpa=VALUES(min_cgpa),max_arrears=VALUES(max_arrears),allowed_departments=VALUES(allowed_departments),min_age=VALUES(min_age),max_age=VALUES(max_age),gap_years_allowed=VALUES(gap_years_allowed),other_requirements=VALUES(other_requirements)")->execute(array_values($elig));
    }
}

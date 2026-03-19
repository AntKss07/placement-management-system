<?php
// ─────────────────────────────────────────────────────────
// STUDENT CONTROLLER
// Dashboard, Profile, Companies, Jobs, Applications,
// Interviews, Resume Builder/Analyser, Assessments,
// Notifications, Documents, Chat, Interview Prep
// ─────────────────────────────────────────────────────────
class StudentController extends Controller {

    private int $studentId;
    private array $student;

    private function init(): void {
        $this->requireRole('student');
        $this->studentId = (int)$_SESSION['user']['id'];
        $db   = Database::connect();
        $stmt = $db->prepare("SELECT * FROM students WHERE student_id = ?");
        $stmt->execute([$this->studentId]);
        $this->student = $stmt->fetch() ?: [];
    }

    public function index(?string $p = null, ?string $s = null): void {
        $this->redirect('student/dashboard');
    }

    // ══ DASHBOARD ══
    public function dashboard(?string $p = null, ?string $s = null): void {
        $this->init();
        $db  = Database::connect();
        $sid = $this->studentId;

        $stats = [
            'total_apps'     => 0,
            'interviews'     => 0,
            'saved_jobs'     => 0,
            'assessments'    => 0,
            'level_name'     => $this->student['level_name'] ?? 'Fresher',
            'total_xp'       => $this->student['total_xp'] ?? 0,
            'profile_pct'    => $this->student['profile_completion'] ?? 0,
            'is_placed'      => $this->student['is_placed'] ?? 0,
        ];

        $run = function(string $sql, array $params=[]) use ($db): int {
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            return (int)$stmt->fetchColumn();
        };

        $stats['total_apps'] = $run("SELECT COUNT(*) FROM applications WHERE student_id=?", [$sid]);
        $stats['interviews'] = $run("SELECT COUNT(*) FROM interviews WHERE student_id=? AND status='Scheduled'", [$sid]);
        $stats['saved_jobs'] = $run("SELECT COUNT(*) FROM saved_jobs WHERE student_id=?", [$sid]);
        $stats['assessments']= $run("SELECT COUNT(*) FROM skill_assessments WHERE student_id=?", [$sid]);

        // Recommended jobs
        require_once APP_ROOT . '/utils/RecommendationEngine.php';
        $recommendedJobs = RecommendationEngine::getTopJobs($sid, 3);

        // Recent applications
        $appStmt = $db->prepare("SELECT a.*, c.name AS company_name, j.job_title
            FROM applications a JOIN companies c ON a.company_id=c.company_id JOIN job_postings j ON a.job_id=j.job_id
            WHERE a.student_id=? ORDER BY a.applied_at DESC LIMIT 5");
        $appStmt->execute([$sid]);
        $recentApps = $appStmt->fetchAll();

        // Upcoming interview
        $intStmt = $db->prepare("SELECT i.*, c.name AS company_name, j.job_title
            FROM interviews i JOIN companies c ON i.company_id=c.company_id
            JOIN applications a ON i.application_id=a.application_id JOIN job_postings j ON a.job_id=j.job_id
            WHERE i.student_id=? AND i.status='Scheduled' AND i.interview_date >= CURDATE()
            ORDER BY i.interview_date, i.interview_time LIMIT 3");
        $intStmt->execute([$sid]);
        $upcomingInterviews = $intStmt->fetchAll();

        // Badges
        $badgeStmt = $db->prepare("SELECT * FROM student_achievements WHERE student_id=? ORDER BY earned_at DESC LIMIT 6");
        $badgeStmt->execute([$sid]);
        $badges = $badgeStmt->fetchAll();

        // Notifications (unread)
        $notifStmt = $db->prepare("SELECT * FROM notifications WHERE user_id=? AND user_type='student' AND is_read=0 ORDER BY created_at DESC LIMIT 5");
        $notifStmt->execute([$sid]);
        $notifications = $notifStmt->fetchAll();

        // Announcements
        $annStmt = $db->query("SELECT * FROM announcements WHERE (target_audience='all' OR target_audience='students') AND (expires_at IS NULL OR expires_at > NOW()) ORDER BY created_at DESC LIMIT 3");
        $announcements = $annStmt->fetchAll();

        $pageTitle = 'My Dashboard';
        $this->render('student/dashboard', compact('stats','recommendedJobs','recentApps','upcomingInterviews','badges','notifications','announcements','pageTitle'));
    }

    // ══ PROFILE ══
    public function profile(?string $p = null, ?string $s = null): void {
        $this->init();
        $db  = Database::connect();
        $sid = $this->studentId;

        $skillStmt = $db->prepare("SELECT * FROM student_skills WHERE student_id=?");
        $skillStmt->execute([$sid]);
        $skills = $skillStmt->fetchAll();

        $projStmt = $db->prepare("SELECT * FROM student_projects WHERE student_id=? ORDER BY start_date DESC");
        $projStmt->execute([$sid]);
        $projects = $projStmt->fetchAll();

        $certStmt = $db->prepare("SELECT * FROM student_certificates WHERE student_id=? ORDER BY issue_date DESC");
        $certStmt->execute([$sid]);
        $certificates = $certStmt->fetchAll();

        $badgeStmt = $db->prepare("SELECT * FROM student_achievements WHERE student_id=? ORDER BY earned_at DESC");
        $badgeStmt->execute([$sid]);
        $badges = $badgeStmt->fetchAll();

        $pageTitle = 'My Profile';
        $student   = $this->student;
        $this->render('student/profile/view', compact('student','skills','projects','certificates','badges','pageTitle'));
    }

    public function profile_edit(?string $p = null, ?string $s = null): void {
        $this->init();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->profile_update_post();
            return;
        }
        $db      = Database::connect();
        $sid     = $this->studentId;
        $student = $this->student;

        $skillStmt = $db->prepare("SELECT * FROM student_skills WHERE student_id=?");
        $skillStmt->execute([$sid]);
        $skills = $skillStmt->fetchAll();

        $projStmt = $db->prepare("SELECT * FROM student_projects WHERE student_id=?");
        $projStmt->execute([$sid]);
        $projects = $projStmt->fetchAll();

        $pageTitle   = 'Edit Profile';
        $csrf        = $this->generateCsrf();
        $departments = ['CSE','IT','ECE','EEE','MECH','CIVIL','AIDS','AIML','OTHER'];
        $this->render('student/profile/edit', compact('student','skills','projects','pageTitle','csrf','departments'));
    }

    private function profile_update_post(): void {
        $this->verifyCsrf();
        $db  = Database::connect();
        $sid = $this->studentId;

        $data = [
            'phone'         => trim($_POST['phone'] ?? ''),
            'github_url'    => trim($_POST['github'] ?? ''),
            'linkedin_url'  => trim($_POST['linkedin'] ?? ''),
            'portfolio_url' => trim($_POST['portfolio'] ?? ''),
            'address'       => trim($_POST['address'] ?? ''),
            'city'          => trim($_POST['city'] ?? ''),
            'state'         => trim($_POST['state'] ?? ''),
        ];

        // Photo upload
        if (!empty($_FILES['photo']['name'])) {
            $upload = FileUploader::upload($_FILES['photo'], 'photo', 'photos');
            if ($upload['success']) {
                if ($this->student['photo']) FileUploader::delete($this->student['photo']);
                $data['photo'] = $upload['path'];
            } else {
                $this->flashError($upload['error']);
            }
        }

        // Resume upload
        if (!empty($_FILES['resume']['name'])) {
            $upload = FileUploader::upload($_FILES['resume'], 'resume', 'resumes');
            if ($upload['success']) {
                if ($this->student['resume_path']) FileUploader::delete($this->student['resume_path']);
                $data['resume_path'] = $upload['path'];
                BadgeEngine::award($sid, 'Resume Ready');
            }
        }

        $set = implode(', ', array_map(fn($k) => "$k=?", array_keys($data)));
        $db->prepare("UPDATE students SET {$set}, updated_at=NOW() WHERE student_id=?")->execute([...array_values($data), $sid]);

        // Skills: delete old, re-insert
        if (isset($_POST['skills'])) {
            $db->prepare("DELETE FROM student_skills WHERE student_id=?")->execute([$sid]);
            $skills = array_filter(array_map('trim', explode(',', $_POST['skills'])));
            foreach ($skills as $skill) {
                if ($skill) $db->prepare("INSERT INTO student_skills (student_id, skill_name) VALUES (?,?)")->execute([$sid, $skill]);
            }
        }

        // Projects
        if (!empty($_POST['project_title'])) {
            $db->prepare("DELETE FROM student_projects WHERE student_id=?")->execute([$sid]);
            foreach ($_POST['project_title'] as $i => $pt) {
                if (!trim($pt)) continue;
                $db->prepare("INSERT INTO student_projects (student_id,project_title,description,tech_stack,github_link,live_link) VALUES (?,?,?,?,?,?)")
                   ->execute([$sid,$pt,$_POST['project_desc'][$i]??'',$_POST['tech_stack'][$i]??'',$_POST['github_link'][$i]??'',$_POST['live_link'][$i]??'']);
            }
        }

        // Recalculate profile completion
        $this->recalcProfileCompletion($sid, $db);

        // Check badges
        BadgeEngine::checkAll($sid);

        $this->flashSuccess('Profile updated successfully!');
        $this->redirect('student/profile');
    }

    // ══ COMPANIES ══
    public function companies(?string $p = null, ?string $s = null): void {
        $this->init();
        $db       = Database::connect();
        $q        = trim($_GET['q'] ?? '');
        $where    = $q ? "WHERE c.name LIKE ? OR c.industry LIKE ?" : "WHERE c.status='active'";
        $params   = $q ? ["%$q%", "%$q%"] : [];
        $stmt     = $db->prepare("SELECT c.*, (SELECT COUNT(*) FROM job_postings j WHERE j.company_id=c.company_id AND j.status='open') AS open_jobs FROM companies c {$where} ORDER BY c.name");
        $stmt->execute($params);
        $companies = $stmt->fetchAll();

        // Eligibility for each company
        foreach ($companies as &$c) {
            $check = EligibilityEngine::check($this->student, $c['company_id']);
            $c['eligible'] = $check['eligible'];
            $c['elig_score'] = $check['score'];
        }

        $pageTitle = 'Companies';
        $this->render('student/companies/index', compact('companies','q','pageTitle'));
    }

    public function companies_view(?string $id = null, ?string $s = null): void {
        $this->init();
        $db   = Database::connect();
        $stmt = $db->prepare("SELECT * FROM companies WHERE company_id=? AND status='active'");
        $stmt->execute([$id]);
        $company = $stmt->fetch();
        if (!$company) { $this->flashError('Company not found.'); $this->redirect('student/companies'); return; }

        $jobsStmt = $db->prepare("SELECT * FROM job_postings WHERE company_id=? AND status='open' AND application_deadline>=CURDATE() ORDER BY created_at DESC");
        $jobsStmt->execute([$id]);
        $jobs = $jobsStmt->fetchAll();

        // Check eligibility for each job
        foreach ($jobs as &$job) {
            $check = EligibilityEngine::check($this->student, (int)$id, $job['job_id']);
            $job['eligible']   = $check['eligible'];
            $job['elig_score'] = $check['score'];
            $job['elig_reasons'] = $check['failReasons'];
        }

        // Reviews
        $reviewStmt = $db->prepare("SELECT cr.*, IF(cr.is_anonymous=1,'Anonymous',s.name) AS reviewer FROM company_reviews cr JOIN students s ON cr.student_id=s.student_id WHERE cr.company_id=? AND cr.is_approved=1 ORDER BY cr.created_at DESC LIMIT 10");
        $reviewStmt->execute([$id]);
        $reviews = $reviewStmt->fetchAll();

        $eligibility     = EligibilityEngine::check($this->student, (int)$id);
        $googleMapsKey   = SystemSetting::get('google_maps_key', '');
        $pageTitle       = $company['name'];
        $this->render('student/companies/view', compact('company','jobs','reviews','eligibility','googleMapsKey','pageTitle'));
    }

    // ══ JOBS ══
    public function jobs(?string $p = null, ?string $s = null): void {
        $this->init();
        $db   = Database::connect();
        $q    = trim($_GET['q'] ?? '');
        $type = trim($_GET['type'] ?? '');
        $dept = trim($_GET['dept'] ?? '');

        $where  = ["j.status='open'", "j.application_deadline >= CURDATE()", "j.remaining_vacancies > 0"];
        $params = [];
        if ($q)    { $where[] = "(j.job_title LIKE ? OR c.name LIKE ?)"; $params[] = "%$q%"; $params[] = "%$q%"; }
        if ($type) { $where[] = "j.job_type=?"; $params[] = $type; }

        $whereSql = 'WHERE ' . implode(' AND ', $where);
        $stmt     = $db->prepare("SELECT j.*, c.name AS company_name, c.logo AS company_logo
            FROM job_postings j JOIN companies c ON j.company_id=c.company_id
            {$whereSql} ORDER BY j.is_featured DESC, j.created_at DESC");
        $stmt->execute($params);
        $jobs = $stmt->fetchAll();

        // Eligibility check + saved status per job
        $savedIds = $this->getSavedJobIds($db);
        foreach ($jobs as &$job) {
            $check     = EligibilityEngine::check($this->student, $job['company_id'], $job['job_id']);
            $job['eligible']   = $check['eligible'];
            $job['elig_score'] = $check['score'];
            $job['is_saved']   = in_array($job['job_id'], $savedIds);

            // Check if already applied
            $appStmt = $db->prepare("SELECT 1 FROM applications WHERE job_id=? AND student_id=?");
            $appStmt->execute([$job['job_id'], $this->studentId]);
            $job['applied'] = (bool)$appStmt->fetchColumn();
        }

        $pageTitle = 'Browse Jobs';
        $csrf      = $this->generateCsrf();
        $this->render('student/jobs/index', compact('jobs','q','type','pageTitle','csrf'));
    }

    public function jobs_view(?string $id = null, ?string $s = null): void {
        $this->init();
        $db   = Database::connect();
        $stmt = $db->prepare("SELECT j.*, c.name AS company_name, c.logo AS company_logo, c.description AS company_desc, c.city, c.latitude, c.longitude
            FROM job_postings j JOIN companies c ON j.company_id=c.company_id WHERE j.job_id=?");
        $stmt->execute([$id]);
        $job  = $stmt->fetch();
        if (!$job) { $this->flashError('Job not found.'); $this->redirect('student/jobs'); return; }

        // Record view
        $db->prepare("INSERT INTO job_views (job_id, student_id, ip_address) VALUES (?,?,?)")->execute([$id, $this->studentId, $_SERVER['REMOTE_ADDR']??'']);

        $eligibility   = EligibilityEngine::check($this->student, $job['company_id'], (int)$id);
        $reqSkills     = json_decode($job['required_skills'] ?? '[]', true) ?: [];
        $skillStmt     = $db->prepare("SELECT skill_name FROM student_skills WHERE student_id=?");
        $skillStmt->execute([$this->studentId]);
        $mySkills      = array_column($skillStmt->fetchAll(), 'skill_name');

        // Applied?
        $appStmt = $db->prepare("SELECT * FROM applications WHERE job_id=? AND student_id=?");
        $appStmt->execute([$id, $this->studentId]);
        $application   = $appStmt->fetch() ?: null;

        // Saved?
        $savedStmt = $db->prepare("SELECT 1 FROM saved_jobs WHERE job_id=? AND student_id=?");
        $savedStmt->execute([$id, $this->studentId]);
        $isSaved = (bool)$savedStmt->fetchColumn();

        $googleMapsKey = SystemSetting::get('google_maps_key', '');
        $pageTitle     = $job['job_title'] . ' — ' . $job['company_name'];
        $csrf          = $this->generateCsrf();
        $this->render('student/jobs/view', compact('job','eligibility','reqSkills','mySkills','application','isSaved','googleMapsKey','pageTitle','csrf'));
    }

    public function jobs_apply(?string $id = null, ?string $s = null): void {
        $this->init();
        $this->verifyCsrf();
        $db   = Database::connect();
        $sid  = $this->studentId;

        // Job check
        $stmt = $db->prepare("SELECT * FROM job_postings WHERE job_id=? AND status='open' AND remaining_vacancies>0 AND application_deadline>=CURDATE()");
        $stmt->execute([$id]);
        $job  = $stmt->fetch();
        if (!$job) { $this->json(['success'=>false,'message'=>'Job is no longer available.']); return; }

        // Eligibility check
        $check = EligibilityEngine::check($this->student, $job['company_id'], (int)$id);
        if (!$check['eligible']) {
            $this->json(['success'=>false,'message'=>'You are not eligible for this position.','reasons'=>$check['failReasons']]);
            return;
        }

        // Already applied?
        $dupStmt = $db->prepare("SELECT 1 FROM applications WHERE job_id=? AND student_id=?");
        $dupStmt->execute([$id, $sid]);
        if ($dupStmt->fetchColumn()) { $this->json(['success'=>false,'message'=>'You already applied for this job.']); return; }

        // Resume path
        $resumePath = $this->student['resume_path'] ?? null;
        if (empty($resumePath)) { $this->json(['success'=>false,'message'=>'Please upload your resume before applying.']); return; }

        // Apply
        $db->prepare("INSERT INTO applications (job_id,student_id,company_id,resume_path,cover_letter)
                      VALUES (?,?,?,?,?)")
           ->execute([$id,$sid,$job['company_id'],$resumePath,trim($_POST['cover_letter']??'')]);
        $appId = (int)$db->lastInsertId();

        // Badge + XP
        $allApps = (int)$db->prepare("SELECT COUNT(*) FROM applications WHERE student_id=?")->execute([$sid]) ? 0 : 0;
        $cntStmt = $db->prepare("SELECT COUNT(*) FROM applications WHERE student_id=?");
        $cntStmt->execute([$sid]);
        $allApps = (int)$cntStmt->fetchColumn();
        if ($allApps === 1) BadgeEngine::award($sid, 'Early Bird');
        BadgeEngine::addXp($sid, 15, 'Applied for job');
        BadgeEngine::checkAll($sid);

        // Notify company
        $this->notify($job['company_id'], 'company', 'New Application Received',
            $this->student['name'] . " applied for {$job['job_title']}", 'application', '/placement/company/applications');

        // Confirm email to student
        EmailService::queue($this->student['email'], $this->student['name'],
            'Application Submitted Successfully', 'application_received_student', [
                'name' => $this->student['name'], 'job_title' => $job['job_title'],
            ]);

        $this->json(['success'=>true,'message'=>'Application submitted successfully!','application_id'=>$appId]);
    }

    public function jobs_save(?string $id = null, ?string $s = null): void {
        $this->init();
        $db = Database::connect();
        $db->prepare("INSERT IGNORE INTO saved_jobs (student_id, job_id) VALUES (?,?)")->execute([$this->studentId, $id]);
        $this->json(['success'=>true,'message'=>'Job saved!']);
    }

    public function jobs_unsave(?string $id = null, ?string $s = null): void {
        $this->init();
        $db = Database::connect();
        $db->prepare("DELETE FROM saved_jobs WHERE student_id=? AND job_id=?")->execute([$this->studentId, $id]);
        $this->json(['success'=>true,'message'=>'Job removed from saved.']);
    }

    public function jobs_saved(?string $p = null, ?string $s = null): void {
        $this->init();
        $db   = Database::connect();
        $stmt = $db->prepare("SELECT j.*, c.name AS company_name FROM saved_jobs sv JOIN job_postings j ON sv.job_id=j.job_id JOIN companies c ON j.company_id=c.company_id WHERE sv.student_id=? ORDER BY sv.saved_at DESC");
        $stmt->execute([$this->studentId]);
        $savedJobs = $stmt->fetchAll();
        $pageTitle = 'Saved Jobs';
        $this->render('student/jobs/saved', compact('savedJobs','pageTitle'));
    }

    // ══ APPLICATIONS ══
    public function applications(?string $p = null, ?string $s = null): void {
        $this->init();
        $db   = Database::connect();
        $stmt = $db->prepare("SELECT a.*, j.job_title, c.name AS company_name, c.logo AS company_logo
            FROM applications a JOIN job_postings j ON a.job_id=j.job_id JOIN companies c ON a.company_id=c.company_id
            WHERE a.student_id=? ORDER BY a.applied_at DESC");
        $stmt->execute([$this->studentId]);
        $applications = $stmt->fetchAll();
        $pageTitle    = 'My Applications';
        $this->render('student/applications/index', compact('applications','pageTitle'));
    }

    public function applications_view(?string $id = null, ?string $s = null): void {
        $this->init();
        $db   = Database::connect();
        $stmt = $db->prepare("SELECT a.*, j.job_title, j.required_skills, c.name AS company_name, c.logo AS company_logo
            FROM applications a JOIN job_postings j ON a.job_id=j.job_id JOIN companies c ON a.company_id=c.company_id
            WHERE a.application_id=? AND a.student_id=?");
        $stmt->execute([$id, $this->studentId]);
        $app  = $stmt->fetch();
        if (!$app) { $this->flashError('Application not found.'); $this->redirect('student/applications'); return; }

        $histStmt = $db->prepare("SELECT * FROM application_status_history WHERE application_id=? ORDER BY changed_at ASC");
        $histStmt->execute([$id]);
        $history = $histStmt->fetchAll();

        // Interview for this application
        $intStmt = $db->prepare("SELECT * FROM interviews WHERE application_id=? ORDER BY interview_date DESC LIMIT 1");
        $intStmt->execute([$id]);
        $interview = $intStmt->fetch() ?: null;

        $pageTitle = $app['job_title'] . ' at ' . $app['company_name'];
        $this->render('student/applications/view', compact('app','history','interview','pageTitle'));
    }

    // ══ INTERVIEWS ══
    public function interviews(?string $p = null, ?string $s = null): void {
        $this->init();
        $db   = Database::connect();
        $stmt = $db->prepare("SELECT i.*, c.name AS company_name, c.logo AS company_logo,
            j.job_title, a.application_status
            FROM interviews i
            JOIN companies c ON i.company_id=c.company_id
            JOIN applications a ON i.application_id=a.application_id
            JOIN job_postings j ON a.job_id=j.job_id
            WHERE i.student_id=? ORDER BY i.interview_date DESC, i.interview_time DESC");
        $stmt->execute([$this->studentId]);
        $interviews = $stmt->fetchAll();
        $pageTitle  = 'My Interviews';
        $this->render('student/interviews/index', compact('interviews','pageTitle'));
    }

    // ══ ASSESSMENTS ══
    public function assessments(?string $p = null, ?string $s = null): void {
        $this->init();
        $db = Database::connect();

        $skills = ['PHP','Python','Java','C++','JavaScript','SQL','Data Structures','Machine Learning'];

        // Past attempts
        $attStmt = $db->prepare("SELECT * FROM skill_assessments WHERE student_id=? ORDER BY test_date DESC");
        $attStmt->execute([$this->studentId]);
        $attempts = $attStmt->fetchAll();

        // Leaderboard top
        $lbStmt = $db->query("SELECT s.name, sa.skill_name, MAX(sa.score) AS top_score
            FROM skill_assessments sa JOIN students s ON sa.student_id=s.student_id
            GROUP BY sa.student_id, sa.skill_name ORDER BY top_score DESC LIMIT 10");
        $leaderboard = $lbStmt->fetchAll();

        $pageTitle = 'Skill Assessments';
        $csrf      = $this->generateCsrf();
        $this->render('student/assessments/index', compact('skills','attempts','leaderboard','pageTitle','csrf'));
    }

    public function assessments_take(?string $skill = null, ?string $s = null): void {
        $this->init();
        if (!$skill) { $this->redirect('student/assessments'); return; }

        $db    = Database::connect();
        $stmt  = $db->prepare("SELECT * FROM assessment_questions WHERE skill_category=? ORDER BY RAND() LIMIT " . ASSESSMENT_QUESTIONS);
        $stmt->execute([$skill]);
        $questions = $stmt->fetchAll();

        if (!$questions) { $this->flashError("No questions available for {$skill}."); $this->redirect('student/assessments'); return; }

        $pageTitle = "Skill Test: {$skill}";
        $csrf      = $this->generateCsrf();
        $this->render('student/assessments/take', compact('questions','skill','pageTitle','csrf'));
    }

    public function assessments_submit(?string $p = null, ?string $s = null): void {
        $this->init();
        $this->verifyCsrf();
        $db    = Database::connect();
        $skill = trim($_POST['skill'] ?? '');
        $time  = (int)($_POST['time_taken'] ?? 0);

        $questions = $db->prepare("SELECT * FROM assessment_questions WHERE skill_category=?");
        $questions->execute([$skill]);
        $allQ   = $questions->fetchAll();

        $correct = 0;
        $total   = count($allQ);

        foreach ($allQ as $q) {
            $qid      = $q['question_id'];
            $answered = $_POST['answer_' . $qid] ?? '';
            if (strtolower($answered) === strtolower($q['correct_option'])) $correct++;
        }

        $score = $total > 0 ? (int)round(($correct / $total) * 100) : 0;
        $db->prepare("INSERT INTO skill_assessments (student_id,skill_name,score,total_questions,correct_answers,time_taken_secs) VALUES (?,?,?,?,?,?)")
           ->execute([$this->studentId,$skill,$score,$total,$correct,$time]);
        $saId = (int)$db->lastInsertId();

        // Award XP and badges
        BadgeEngine::addXp($this->studentId, (int)round($score / 5), "Assessment: {$skill}");
        if ($score >= 90)  BadgeEngine::award($this->studentId, 'Assessment Ace');
        if ($score === 100) BadgeEngine::award($this->studentId, 'Perfect Score');
        BadgeEngine::checkAll($this->studentId);

        $this->redirect("student/assessments/results/{$saId}");
    }

    public function assessments_results(?string $id = null, ?string $s = null): void {
        $this->init();
        $db   = Database::connect();
        $stmt = $db->prepare("SELECT * FROM skill_assessments WHERE assessment_id=? AND student_id=?");
        $stmt->execute([$id, $this->studentId]);
        $result = $stmt->fetch();
        if (!$result) { $this->redirect('student/assessments'); return; }

        $prevBest = (int)$db->prepare("SELECT MAX(score) FROM skill_assessments WHERE student_id=? AND skill_name=?")->execute([$this->studentId,$result['skill_name']]) ? 0 : 0;
        $bestStmt = $db->prepare("SELECT MAX(score) FROM skill_assessments WHERE student_id=? AND skill_name=?");
        $bestStmt->execute([$this->studentId,$result['skill_name']]);
        $prevBest = (int)$bestStmt->fetchColumn();

        $pageTitle = 'Assessment Results';
        $this->render('student/assessments/results', compact('result','prevBest','pageTitle'));
    }

    // ══ RESUME ANALYSER ══
    public function resume_analyser(?string $p = null, ?string $s = null): void {
        $this->init();
        $student   = $this->student;
        $pageTitle = 'Resume Analyser';
        $csrf      = $this->generateCsrf();
        $this->render('student/resume_analyser', compact('student','pageTitle','csrf'));
    }

    public function resume_analyser_analyse(?string $p = null, ?string $s = null): void {
        $this->init();
        $this->verifyCsrf();
        $db  = Database::connect();
        $sid = $this->studentId;

        // Use uploaded resume or existing
        $resumePath = null;
        if (!empty($_FILES['resume']['name'])) {
            $upload = FileUploader::upload($_FILES['resume'], 'resume', 'resumes/analysis');
            if ($upload['success']) {
                $resumePath = APP_ROOT . '/' . $upload['path'];
            } else {
                $this->flashError($upload['error']);
                $this->redirect('student/resume_analyser');
                return;
            }
        } elseif ($this->student['resume_path']) {
            $resumePath = APP_ROOT . '/' . $this->student['resume_path'];
        }

        if (!$resumePath || !file_exists($resumePath)) {
            $this->flashError('Please upload a resume to analyse.');
            $this->redirect('student/resume_analyser');
            return;
        }

        require_once APP_ROOT . '/utils/ResumeAnalyser.php';
        $analysis  = ResumeAnalyser::analyse($resumePath);
        $student   = $this->student;
        $pageTitle = 'Resume Analysis Results';
        $this->render('student/resume_analyser', compact('student','analysis','pageTitle','csrf') + ['csrf' => $this->generateCsrf()]);
    }

    // ══ RESUME BUILDER ══
    public function resume_builder(?string $p = null, ?string $s = null): void {
        $this->init();
        $db   = Database::connect();
        $sid  = $this->studentId;

        $skillStmt = $db->prepare("SELECT * FROM student_skills WHERE student_id=?");
        $skillStmt->execute([$sid]);
        $skills = $skillStmt->fetchAll();

        $projStmt = $db->prepare("SELECT * FROM student_projects WHERE student_id=?");
        $projStmt->execute([$sid]);
        $projects = $projStmt->fetchAll();

        $certStmt = $db->prepare("SELECT * FROM student_certificates WHERE student_id=?");
        $certStmt->execute([$sid]);
        $certificates = $certStmt->fetchAll();

        $student   = $this->student;
        $pageTitle = 'Resume Builder';
        $csrf      = $this->generateCsrf();
        $this->render('student/resume_builder', compact('student','skills','projects','certificates','pageTitle','csrf'));
    }

    // ══ NOTIFICATIONS ══
    public function notifications(?string $p = null, ?string $s = null): void {
        $this->init();
        $db   = Database::connect();
        // Mark all as read
        $db->prepare("UPDATE notifications SET is_read=1 WHERE user_id=? AND user_type='student'")->execute([$this->studentId]);
        $stmt = $db->prepare("SELECT * FROM notifications WHERE user_id=? AND user_type='student' ORDER BY created_at DESC LIMIT 50");
        $stmt->execute([$this->studentId]);
        $notifications = $stmt->fetchAll();
        $pageTitle     = 'Notifications';
        $this->render('student/notifications', compact('notifications','pageTitle'));
    }

    // ══ DOCUMENTS ══
    public function documents(?string $p = null, ?string $s = null): void {
        $this->init();
        $db   = Database::connect();
        $stmt = $db->prepare("SELECT * FROM documents WHERE student_id=? ORDER BY uploaded_at DESC");
        $stmt->execute([$this->studentId]);
        $documents = $stmt->fetchAll();
        $pageTitle = 'My Documents';
        $csrf      = $this->generateCsrf();
        $this->render('student/documents', compact('documents','pageTitle','csrf'));
    }

    public function documents_upload(?string $p = null, ?string $s = null): void {
        $this->init();
        $this->verifyCsrf();
        $db   = Database::connect();
        $type = $_POST['doc_type'] ?? 'document';
        if (empty($_FILES['document']['name'])) { $this->flashError('No file selected.'); $this->redirect('student/documents'); return; }

        $upload = FileUploader::upload($_FILES['document'], $type, 'documents/' . $this->studentId);
        if (!$upload['success']) { $this->flashError($upload['error']); $this->redirect('student/documents'); return; }

        $db->prepare("INSERT INTO documents (student_id, document_type, document_path, file_name, file_size) VALUES (?,?,?,?,?)")
           ->execute([$this->studentId, $type, $upload['path'], $_FILES['document']['name'], $_FILES['document']['size']]);
        $this->flashSuccess('Document uploaded successfully.');
        $this->redirect('student/documents');
    }

    public function documents_delete(?string $id = null, ?string $s = null): void {
        $this->init();
        $this->verifyCsrf();
        $db   = Database::connect();
        $stmt = $db->prepare("SELECT * FROM documents WHERE document_id=? AND student_id=?");
        $stmt->execute([$id, $this->studentId]);
        $doc  = $stmt->fetch();
        if ($doc) {
            FileUploader::delete($doc['document_path']);
            $db->prepare("DELETE FROM documents WHERE document_id=?")->execute([$id]);
            $this->flashSuccess('Document deleted.');
        }
        $this->redirect('student/documents');
    }

    // ══ CHAT ══
    public function chat(?string $p = null, ?string $s = null): void {
        $this->init();
        $db   = Database::connect();
        $sid  = $this->studentId;

        // Conversation list
        $stmt = $db->prepare("SELECT DISTINCT m.sender_id, m.sender_type, m.receiver_id, m.receiver_type, m.sent_at
            FROM messages m WHERE (m.receiver_id=? AND m.receiver_type='student') OR (m.sender_id=? AND m.sender_type='student')
            ORDER BY m.sent_at DESC");
        $stmt->execute([$sid, $sid]);
        $conversations = $stmt->fetchAll();

        // Active chat partner
        $withId   = (int)($_GET['with_id'] ?? 0);
        $withType = clean($_GET['with_type'] ?? '');
        $messages = [];
        if ($withId && $withType) {
            $msgStmt = $db->prepare("SELECT * FROM messages
                WHERE (sender_id=? AND sender_type='student' AND receiver_id=? AND receiver_type=?)
                   OR (sender_id=? AND sender_type=? AND receiver_id=? AND receiver_type='student')
                ORDER BY sent_at ASC LIMIT 100");
            $msgStmt->execute([$sid,$withId,$withType,$withId,$withType,$sid]);
            $messages = $msgStmt->fetchAll();
            // Mark as read
            $db->prepare("UPDATE messages SET is_read=1 WHERE receiver_id=? AND receiver_type='student' AND sender_id=? AND sender_type=?")->execute([$sid,$withId,$withType]);
        }

        $pageTitle = 'Messages';
        $csrf      = $this->generateCsrf();
        $this->render('student/chat', compact('conversations','messages','withId','withType','pageTitle','csrf'));
    }

    // ══ INTERVIEW PREP ══
    public function interview_prep(?string $p = null, ?string $s = null): void {
        $this->init();
        $db      = Database::connect();
        $applied = $db->prepare("SELECT DISTINCT a.company_id, c.name AS company_name, c.logo FROM applications a JOIN companies c ON a.company_id=c.company_id WHERE a.student_id=?");
        $applied->execute([$this->studentId]);
        $appliedCompanies = $applied->fetchAll();

        $faqStmt = $db->query("SELECT * FROM faq WHERE is_active=1 ORDER BY display_order");
        $faqs    = $faqStmt->fetchAll();

        $pageTitle = 'Interview Preparation';
        $this->render('student/interview_prep/index', compact('appliedCompanies','faqs','pageTitle'));
    }

    public function interview_prep_company(?string $companyId = null, ?string $s = null): void {
        $this->init();
        $db     = Database::connect();
        $stmt   = $db->prepare("SELECT * FROM companies WHERE company_id=?");
        $stmt->execute([$companyId]);
        $company = $stmt->fetch();
        if (!$company) { $this->redirect('student/interview_prep'); return; }

        $expStmt = $db->prepare("SELECT ie.*, s.name AS reviewer, s.department FROM interview_experiences ie JOIN students s ON ie.student_id=s.student_id WHERE ie.company_id=? AND ie.is_approved=1 ORDER BY ie.created_at DESC");
        $expStmt->execute([$companyId]);
        $experiences = $expStmt->fetchAll();

        $pageTitle = 'Prep: ' . $company['name'];
        $csrf      = $this->generateCsrf();
        $this->render('student/interview_prep/company', compact('company','experiences','pageTitle','csrf'));
    }

    public function interview_prep_submit(?string $companyId = null, ?string $s = null): void {
        $this->init();
        $this->verifyCsrf();
        $db   = Database::connect();
        $data = [
            'company_id'       => (int)$companyId,
            'student_id'       => $this->studentId,
            'job_role'         => trim($_POST['job_role'] ?? ''),
            'interview_rounds' => (int)($_POST['interview_rounds'] ?? 1),
            'questions_asked'  => trim($_POST['questions_asked'] ?? ''),
            'difficulty_level' => $_POST['difficulty_level'] ?? 'Medium',
            'outcome'          => $_POST['outcome'] ?? 'Rejected',
            'tips'             => trim($_POST['tips'] ?? ''),
        ];
        $db->prepare("INSERT INTO interview_experiences (company_id,student_id,job_role,interview_rounds,questions_asked,difficulty_level,outcome,tips) VALUES (?,?,?,?,?,?,?,?)")->execute(array_values($data));
        $this->flashSuccess('Thank you for sharing your experience!');
        $this->redirect("student/interview_prep/{$companyId}");
    }

    // ══ Private Helpers ══
    private function getSavedJobIds(PDO $db): array {
        $stmt = $db->prepare("SELECT job_id FROM saved_jobs WHERE student_id=?");
        $stmt->execute([$this->studentId]);
        return array_column($stmt->fetchAll(), 'job_id');
    }

    private function recalcProfileCompletion(int $sid, PDO $db): void {
        $student = $this->student;
        $score   = 0;

        if (!empty($student['name']))        $score += 10;
        if (!empty($student['phone']))       $score += 10;
        if (!empty($student['photo']))       $score += 10;
        if (!empty($student['address']))     $score += 5;
        if (!empty($student['linkedin_url']))$score += 10;
        if (!empty($student['github_url'])) $score += 10;
        if (!empty($student['resume_path'])) $score += 15;

        $sc = (int)$db->prepare("SELECT COUNT(*) FROM student_skills WHERE student_id=?")->execute([$sid]) ? 0 : 0;
        $scStmt = $db->prepare("SELECT COUNT(*) FROM student_skills WHERE student_id=?");
        $scStmt->execute([$sid]);
        $sc = (int)$scStmt->fetchColumn();
        if ($sc >= 3) $score += 10;

        $pc = (int)(($db->prepare("SELECT COUNT(*) FROM student_projects WHERE student_id=?") && false) ? 0 : 0);
        $pcStmt = $db->prepare("SELECT COUNT(*) FROM student_projects WHERE student_id=?");
        $pcStmt->execute([$sid]);
        $pc = (int)$pcStmt->fetchColumn();
        if ($pc >= 1) $score += 10;

        if (!empty($student['cgpa']))     $score += 5;
        if (!empty($student['tenth_percentage'])) $score += 5;

        $score = min(100, $score);
        $db->prepare("UPDATE students SET profile_completion=? WHERE student_id=?")->execute([$score, $sid]);
    }
}

function clean(string $s): string {
    return htmlspecialchars(strip_tags(trim($s)));
}

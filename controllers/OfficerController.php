<?php
// ─────────────────────────────────────────────────────────
// OFFICER CONTROLLER — Placement Officer Portal
// ─────────────────────────────────────────────────────────
class OfficerController extends Controller {

    private function init(): void {
        $this->requireRole('officer');
    }

    public function index(?string $p = null, ?string $s = null): void { $this->redirect('officer/dashboard'); }

    public function dashboard(?string $p = null, ?string $s = null): void {
        $this->init();
        $db    = Database::connect();
        $offId = $_SESSION['user']['id'];

        $stmt = $db->prepare("SELECT * FROM placement_officers WHERE officer_id=?");
        $stmt->execute([$offId]);
        $officer = $stmt->fetch();

        $dept  = $officer['department'] ?? 'ALL';
        $where = ($dept !== 'ALL') ? "WHERE department=?" : "";
        $params= ($dept !== 'ALL') ? [$dept] : [];

        $run = function(string $sql, array $pr=[]) use ($db): int { $st=$db->prepare($sql); $st->execute($pr); return (int)$st->fetchColumn(); };

        $stats = [
            'my_students'   => $run("SELECT COUNT(*) FROM students{$where}", $params),
            'placed'        => $run("SELECT COUNT(*) FROM students s WHERE s.is_placed=1" . ($dept!=='ALL' ? " AND s.department='{$dept}'" : '')),
            'active_drives' => $run("SELECT COUNT(*) FROM job_postings WHERE status='open'"),
            'interviews_today' => $run("SELECT COUNT(*) FROM interviews WHERE interview_date=CURDATE()"),
        ];

        $recentStudents = $db->prepare("SELECT * FROM students{$where} ORDER BY created_at DESC LIMIT 10");
        $recentStudents->execute($params);
        $students = $recentStudents->fetchAll();

        $pageTitle = 'Officer Dashboard';
        $this->render('officer/dashboard', compact('stats','students','officer','pageTitle'));
    }

    public function students(?string $p = null, ?string $s = null): void {
        $this->init();
        $db  = Database::connect();
        $stmt= $db->prepare("SELECT * FROM placement_officers WHERE officer_id=?");
        $stmt->execute([$_SESSION['user']['id']]);
        $officer = $stmt->fetch();
        $dept = $officer['department'] ?? 'ALL';
        $where = ($dept !== 'ALL') ? "WHERE department=?" : "";
        $params = ($dept !== 'ALL') ? [$dept] : [];

        $stStmt = $db->prepare("SELECT * FROM students{$where} ORDER BY name");
        $stStmt->execute($params);
        $students  = $stStmt->fetchAll();
        $pageTitle = 'My Students';
        $this->render('officer/students', compact('students','pageTitle'));
    }

    public function drives(?string $p = null, ?string $s = null): void {
        $this->init();
        $db   = Database::connect();
        $stmt = $db->query("SELECT j.*, c.name AS company_name, c.logo FROM job_postings j JOIN companies c ON j.company_id=c.company_id WHERE j.status='open' ORDER BY j.application_deadline ASC");
        $jobs = $stmt->fetchAll();
        $pageTitle = 'Placement Drives';
        $this->render('officer/drives', compact('jobs','pageTitle'));
    }

    public function announcements(?string $p = null, ?string $s = null): void {
        $this->init();
        $db = Database::connect();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $db->prepare("INSERT INTO announcements (title,content,target_audience,priority,created_by) VALUES (?,?,?,?,?)")
               ->execute([trim($_POST['title']??''), trim($_POST['content']??''), $_POST['target_audience']??'students', $_POST['priority']??'normal', $_SESSION['user']['id']]);
            $this->flashSuccess('Announcement posted.');
            $this->redirect('officer/announcements');
            return;
        }
        $announcements = $db->query("SELECT * FROM announcements ORDER BY created_at DESC")->fetchAll();
        $pageTitle     = 'Announcements';
        $csrf          = $this->generateCsrf();
        $this->render('officer/announcements', compact('announcements','pageTitle','csrf'));
    }
}

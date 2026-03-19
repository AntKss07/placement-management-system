<?php
// ─────────────────────────────────────────────────────────
// EXPERT CONTROLLER — Industry Expert Portal
// ─────────────────────────────────────────────────────────
class ExpertController extends Controller {

    private function init(): void { $this->requireRole('expert'); }

    public function index(?string $p = null, ?string $s = null): void { $this->redirect('expert/dashboard'); }

    public function dashboard(?string $p = null, ?string $s = null): void {
        $this->init();
        $db       = Database::connect();
        $expertId = (int)$_SESSION['user']['id'];

        $stmt     = $db->prepare("SELECT * FROM industry_experts WHERE expert_id=?");
        $stmt->execute([$expertId]);
        $expert   = $stmt->fetch();

        // Upcoming lectures
        $lecStmt  = $db->prepare("SELECT * FROM expert_sessions WHERE expert_id=? AND session_date>=CURDATE() AND status='Scheduled' ORDER BY session_date LIMIT 5");
        $lecStmt->execute([$expertId]);
        $upcomingLectures = $lecStmt->fetchAll();

        $pageTitle = 'Expert Dashboard';
        $this->render('expert/dashboard', compact('expert','upcomingLectures','pageTitle'));
    }

    public function lectures(?string $p = null, ?string $s = null): void {
        $this->init();
        $db       = Database::connect();
        $expertId = (int)$_SESSION['user']['id'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $data = [
                'expert_id'    => $expertId,
                'title'        => trim($_POST['title'] ?? ''),
                'description'  => trim($_POST['description'] ?? ''),
                'session_date' => $_POST['session_date'] ?? '',
                'session_time' => $_POST['session_time'] ?? '',
                'mode'         => $_POST['mode'] ?? 'Online',
                'meeting_link' => trim($_POST['meeting_link'] ?? ''),
                'target_dept'  => trim($_POST['target_dept'] ?? ''),
            ];
            $db->prepare("INSERT INTO expert_sessions (expert_id,title,description,session_date,session_time,mode,meeting_link,target_dept) VALUES (?,?,?,?,?,?,?,?)")->execute(array_values($data));
            $this->flashSuccess('Lecture scheduled.');
            $this->redirect('expert/lectures');
            return;
        }

        $lecStmt  = $db->prepare("SELECT * FROM expert_sessions WHERE expert_id=? ORDER BY session_date DESC");
        $lecStmt->execute([$expertId]);
        $lectures  = $lecStmt->fetchAll();
        $pageTitle = 'My Lectures';
        $csrf      = $this->generateCsrf();
        $this->render('expert/lectures', compact('lectures','pageTitle','csrf'));
    }

    public function reviews(?string $p = null, ?string $s = null): void {
        $this->init();
        $pageTitle = 'Project Reviews';
        $this->render('expert/reviews', compact('pageTitle'));
    }
}

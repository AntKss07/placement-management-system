<?php
// ─────────────────────────────────────────────────────────
// MENTOR CONTROLLER — Alumni Mentor Portal
// ─────────────────────────────────────────────────────────
class MentorController extends Controller {

    private function init(): void { $this->requireRole('mentor'); }

    public function index(?string $p = null, ?string $s = null): void { $this->redirect('mentor/dashboard'); }

    public function dashboard(?string $p = null, ?string $s = null): void {
        $this->init();
        $db       = Database::connect();
        $mentorId = (int)$_SESSION['user']['id'];

        $stmt     = $db->prepare("SELECT * FROM alumni_mentors WHERE mentor_id=?");
        $stmt->execute([$mentorId]);
        $mentor   = $stmt->fetch();

        // Connections
        $connStmt = $db->prepare("SELECT mc.*, s.name AS student_name, s.department, s.photo
            FROM mentor_connections mc JOIN students s ON mc.student_id=s.student_id
            WHERE mc.mentor_id=? ORDER BY mc.connected_at DESC LIMIT 10");
        $connStmt->execute([$mentorId]);
        $connections = $connStmt->fetchAll();

        // Upcoming sessions
        $sessStmt = $db->prepare("SELECT * FROM mentor_sessions WHERE mentor_id=? AND session_date >= CURDATE() AND status='Scheduled' ORDER BY session_date LIMIT 3");
        $sessStmt->execute([$mentorId]);
        $upcomingSessions = $sessStmt->fetchAll();

        $pageTitle = 'Mentor Dashboard';
        $this->render('mentor/dashboard', compact('mentor','connections','upcomingSessions','pageTitle'));
    }

    public function connections(?string $p = null, ?string $s = null): void {
        $this->init();
        $db       = Database::connect();
        $mentorId = (int)$_SESSION['user']['id'];

        $connStmt = $db->prepare("SELECT mc.*, s.name AS student_name, s.email, s.department, s.cgpa, s.photo
            FROM mentor_connections mc JOIN students s ON mc.student_id=s.student_id
            WHERE mc.mentor_id=? ORDER BY mc.connected_at DESC");
        $connStmt->execute([$mentorId]);
        $connections = $connStmt->fetchAll();

        $pageTitle = 'Mentee Connections';
        $csrf      = $this->generateCsrf();
        $this->render('mentor/connections', compact('connections','pageTitle','csrf'));
    }

    public function sessions(?string $p = null, ?string $s = null): void {
        $this->init();
        $db       = Database::connect();
        $mentorId = (int)$_SESSION['user']['id'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $data = [
                'mentor_id'        => $mentorId,
                'student_id'       => (int)($_POST['student_id'] ?? 0),
                'session_date'     => $_POST['session_date'] ?? '',
                'session_time'     => $_POST['session_time'] ?? '',
                'session_mode'     => $_POST['session_mode'] ?? 'Online',
                'meeting_link'     => trim($_POST['meeting_link'] ?? ''),
                'topic'            => trim($_POST['topic'] ?? ''),
            ];
            $db->prepare("INSERT INTO mentor_sessions (mentor_id,student_id,session_date,session_time,session_mode,meeting_link,topic) VALUES (?,?,?,?,?,?,?)")->execute(array_values($data));

            // Notify student
            $sStmt = $db->prepare("SELECT name, email FROM students WHERE student_id=?");
            $sStmt->execute([$data['student_id']]);
            $st = $sStmt->fetch();
            if ($st) {
                $this->notify($data['student_id'], 'student', '📅 Mentoring Session Scheduled', "On {$data['session_date']} at {$data['session_time']}: {$data['topic']}", 'general', '/placement/student/notifications');
            }

            $this->flashSuccess('Session scheduled!');
            $this->redirect('mentor/sessions');
            return;
        }

        $sessStmt = $db->prepare("SELECT ms.*, s.name AS student_name FROM mentor_sessions ms JOIN students s ON ms.student_id=s.student_id WHERE ms.mentor_id=? ORDER BY ms.session_date DESC");
        $sessStmt->execute([$mentorId]);
        $sessions = $sessStmt->fetchAll();

        // List own mentees for dropdown
        $connStmt = $db->prepare("SELECT mc.student_id, s.name FROM mentor_connections mc JOIN students s ON mc.student_id=s.student_id WHERE mc.mentor_id=? AND mc.status='accepted'");
        $connStmt->execute([$mentorId]);
        $mentees = $connStmt->fetchAll();

        $pageTitle = 'Mentoring Sessions';
        $csrf      = $this->generateCsrf();
        $this->render('mentor/sessions', compact('sessions','mentees','pageTitle','csrf'));
    }
}

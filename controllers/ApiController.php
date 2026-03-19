<?php
// ─────────────────────────────────────────────────────────
// API CONTROLLER — JSON endpoints for AJAX/SSE clients
// All routes under /api/...
// ─────────────────────────────────────────────────────────
class ApiController extends Controller {

    public function index(?string $p = null, ?string $s = null): void {
        $this->json(['status' => 'Placement Portal API v1.0']);
    }

    // GET /api/vacancy?job_id=N
    public function vacancy(?string $p = null, ?string $s = null): void {
        $jobId = (int)($_GET['job_id'] ?? 0);
        if (!$jobId) { $this->json(['error' => 'job_id required'], 400); return; }
        $db   = Database::connect();
        $stmt = $db->prepare("SELECT job_id, job_title, total_vacancies, filled_positions, remaining_vacancies, status FROM job_postings WHERE job_id=?");
        $stmt->execute([$jobId]);
        $job  = $stmt->fetch();
        if (!$job) { $this->json(['error' => 'Job not found'], 404); return; }

        $pct = $job['total_vacancies'] > 0 ? round(($job['filled_positions'] / $job['total_vacancies']) * 100, 1) : 0;
        $this->json(array_merge($job, ['fill_percentage' => $pct]));
    }

    // GET /api/notifications/unread_count
    public function notifications(?string $action = null, ?string $s = null): void {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) { $this->json(['count' => 0]); return; }

        $db   = Database::connect();
        $stmt = $db->prepare("SELECT COUNT(*) FROM notifications WHERE user_id=? AND user_type=? AND is_read=0");
        $stmt->execute([$_SESSION['user']['id'], $_SESSION['user']['role']]);
        $count = (int)$stmt->fetchColumn();

        if ($action === 'unread_count') {
            $this->json(['count' => $count]);
        } else {
            $stmt2 = $db->prepare("SELECT * FROM notifications WHERE user_id=? AND user_type=? ORDER BY created_at DESC LIMIT 20");
            $stmt2->execute([$_SESSION['user']['id'], $_SESSION['user']['role']]);
            $this->json(['notifications' => $stmt2->fetchAll(), 'unread_count' => $count]);
        }
    }

    // POST /api/eligibility/check — body: {student_id, company_id, job_id?}
    public function eligibility(?string $p = null, ?string $s = null): void {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) { $this->json(['error' => 'Unauthorized'], 401); return; }

        $companyId = (int)($_POST['company_id'] ?? $_GET['company_id'] ?? 0);
        $jobId     = (int)($_POST['job_id'] ?? $_GET['job_id'] ?? 0);
        $studentId = (int)($_POST['student_id'] ?? $_SESSION['user']['id']);

        $db   = Database::connect();
        $stmt = $db->prepare("SELECT * FROM students WHERE student_id=?");
        $stmt->execute([$studentId]);
        $student = $stmt->fetch();

        if (!$student) { $this->json(['error' => 'Student not found'], 404); return; }

        $result = EligibilityEngine::check($student, $companyId, $jobId ?: null);
        $this->json($result);
    }

    // GET /api/recommendations — returns top job recommendations for logged-in student
    public function recommendations(?string $p = null, ?string $s = null): void {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
            $this->json(['jobs' => []]);
            return;
        }
        $jobs = RecommendationEngine::getTopJobs((int)$_SESSION['user']['id'], (int)($_GET['limit'] ?? 5));
        $this->json(['jobs' => $jobs]);
    }

    // POST /api/chat/send
    public function chat(?string $p = null, ?string $s = null): void {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) { $this->json(['error' => 'Unauthorized'], 401); return; }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $this->json(['error' => 'POST required'], 405); return; }

        $u          = $_SESSION['user'];
        $receiverId = (int)($_POST['receiver_id'] ?? 0);
        $receiverType = trim($_POST['receiver_type'] ?? '');
        $text       = trim($_POST['message'] ?? '');

        if (!$receiverId || !$receiverType || !$text) {
            $this->json(['error' => 'receiver_id, receiver_type, message required'], 400);
            return;
        }

        $db = Database::connect();
        $db->prepare("INSERT INTO messages (sender_id,sender_type,receiver_id,receiver_type,message_text) VALUES (?,?,?,?,?)")
           ->execute([$u['id'], $u['role'], $receiverId, $receiverType, $text]);
        $msgId = (int)$db->lastInsertId();

        $this->json(['success' => true, 'message_id' => $msgId, 'sent_at' => date('Y-m-d H:i:s')]);
    }

    // POST /api/apply — AJAX job application
    public function apply(?string $p = null, ?string $s = null): void {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
            $this->json(['success' => false, 'message' => 'Unauthorized'], 401);
            return;
        }

        // Delegate to StudentController::jobs_apply
        require_once APP_ROOT . '/controllers/StudentController.php';
        $sc  = new StudentController();
        $jobId = (int)($_POST['job_id'] ?? 0);
        $sc->jobs_apply((string)$jobId);
    }

    // GET /api/dashboard_stats — SSE fallback: all in one JSON
    public function dashboard_stats(?string $p = null, ?string $s = null): void {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            $this->json(['error' => 'Admin only'], 403);
            return;
        }

        $db    = Database::connect();
        $this->json([
            'total_students' => (int)$db->query("SELECT COUNT(*) FROM students WHERE status='active'")->fetchColumn(),
            'total_placed'   => (int)$db->query("SELECT COUNT(*) FROM students WHERE is_placed=1")->fetchColumn(),
            'open_jobs'      => (int)$db->query("SELECT COUNT(*) FROM job_postings WHERE status='open'")->fetchColumn(),
            'total_apps'     => (int)$db->query("SELECT COUNT(*) FROM applications")->fetchColumn(),
        ]);
    }
}

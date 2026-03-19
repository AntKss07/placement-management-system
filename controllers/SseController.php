<?php
// ─────────────────────────────────────────────────────────
// SSE CONTROLLER — Server-Sent Events for live dashboard
// ─────────────────────────────────────────────────────────
class SseController extends Controller {

    // GET /sse/dashboard
    public function dashboard(?string $p = null, ?string $s = null): void {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            http_response_code(401);
            exit;
        }

        header('Content-Type: text/event-stream');
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('X-Accel-Buffering: no');
        header('Connection: keep-alive');

        // Disable output buffering
        while (ob_get_level()) ob_end_flush();
        set_time_limit(120);

        $db   = Database::connect();
        $role = $_SESSION['user']['role'];
        $uid  = $_SESSION['user']['id'];
        $tick = 0;

        while (true) {
            $data = $this->collectStats($db, $role, $uid);
            $data['tick'] = ++$tick;

            echo "event: stats\n";
            echo "data: " . json_encode($data) . "\n\n";

            // Keep-alive heartbeat every 30s
            if ($tick % 5 === 0) {
                echo ": heartbeat\n\n";
            }

            if (ob_get_level()) ob_flush();
            flush();

            if (connection_aborted()) break;
            sleep(6);
        }
        exit;
    }

    private function collectStats(PDO $db, string $role, int $uid): array {
        return match($role) {
            'admin' => [
                'total_students' => (int)$db->query("SELECT COUNT(*) FROM students WHERE status='active'")->fetchColumn(),
                'total_placed'   => (int)$db->query("SELECT COUNT(*) FROM students WHERE is_placed=1")->fetchColumn(),
                'open_jobs'      => (int)$db->query("SELECT COUNT(*) FROM job_postings WHERE status='open'")->fetchColumn(),
                'total_apps'     => (int)$db->query("SELECT COUNT(*) FROM applications")->fetchColumn(),
                'today_interviews'=> (int)$db->query("SELECT COUNT(*) FROM interviews WHERE interview_date=CURDATE() AND status='Scheduled'")->fetchColumn(),
                'unread_notifs'  => (int)$db->prepare("SELECT COUNT(*) FROM notifications WHERE user_id={$uid} AND user_type='admin' AND is_read=0")->execute() ? 0 : 0,
            ],
            'company' => [
                'open_jobs'  => (int)$db->prepare("SELECT COUNT(*) FROM job_postings WHERE company_id=? AND status='open'")->execute([$uid]) ? 0 : 0,
                'new_apps'   => (int)$db->prepare("SELECT COUNT(*) FROM applications WHERE company_id=? AND application_status='Applied'")->execute([$uid]) ? 0 : 0,
            ],
            'student' => [
                'unread_notifs' => (int)$db->prepare("SELECT COUNT(*) FROM notifications WHERE user_id=? AND user_type='student' AND is_read=0")->execute([$uid]) ? 0 : 0,
            ],
            default   => [],
        };
    }
}

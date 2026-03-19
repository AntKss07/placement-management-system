<?php
// ─────────────────────────────────────────────────────────
// BASE CONTROLLER
// ─────────────────────────────────────────────────────────
class Controller {

    // Render a view inside a layout
    protected function render(string $view, array $data = [], string $layout = 'main'): void {
        extract($data);
        ob_start();
        $viewFile = APP_ROOT . "/views/{$view}.php";
        if (!file_exists($viewFile)) {
            error_log("View not found: {$viewFile}");
        } else {
            require $viewFile;
        }
        $content = ob_get_clean();
        $layoutFile = APP_ROOT . "/views/layouts/{$layout}.php";
        require $layoutFile;
    }

    // Return JSON for AJAX endpoints
    protected function json(mixed $data, int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    // Redirect helper
    protected function redirect(string $url): void {
        header('Location: ' . BASE_URL . '/' . ltrim($url, '/'));
        exit;
    }

    // Flash message helpers
    protected function flashSuccess(string $message): void {
        $_SESSION['flash_success'] = $message;
    }

    protected function flashError(string $message): void {
        $_SESSION['flash_error'] = $message;
    }

    protected function flashData(string $key, mixed $value): void {
        $_SESSION['flash_data'][$key] = $value;
    }

    // Auth guard — call at top of every protected method
    protected function requireRole(string ...$roles): void {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], $roles)) {
            // Store intended URL for redirect after login
            $_SESSION['intended_url'] = $_SERVER['REQUEST_URI'] ?? '';
            $this->redirect('login');
        }

        // Refresh last_active in user_sessions
        try {
            $db = Database::connect();
            $db->prepare("UPDATE user_sessions SET last_active = NOW() WHERE session_id = ? AND is_active = 1")
               ->execute([session_id()]);

            // Session timeout check
            $timeout = (int)(SystemSetting::get('session_timeout_mins') ?? 30) * 60;
            if (isset($_SESSION['last_active']) && (time() - $_SESSION['last_active']) > $timeout) {
                $db->prepare("UPDATE user_sessions SET is_active = 0 WHERE session_id = ?")
                   ->execute([session_id()]);
                session_destroy();
                header('Location: ' . BASE_URL . '/login?reason=timeout');
                exit;
            }
        } catch (Exception $e) {
            error_log('requireRole DB error: ' . $e->getMessage());
        }

        $_SESSION['last_active'] = time();
    }

    // CSRF token generation
    protected function generateCsrf(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // CSRF token verification (POST requests)
    protected function verifyCsrf(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
            if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
                http_response_code(403);
                die('<h2 style="font-family:sans-serif;color:#c00;">CSRF validation failed. Please go back and try again.</h2>');
            }
        }
    }

    // Audit log helper
    protected function auditLog(string $action, string $table = '', int $recordId = 0, array $old = [], array $new = []): void {
        if (!isset($_SESSION['user'])) return;
        try {
            $db = Database::connect();
            $u  = $_SESSION['user'];
            $db->prepare("INSERT INTO user_activity_logs (user_id, user_type, action, table_name, record_id, old_value, new_value, ip_address)
                          VALUES (?,?,?,?,?,?,?,?)")
               ->execute([
                   $u['id'], $u['role'], $action, $table, $recordId,
                   $old ? json_encode($old) : null,
                   $new ? json_encode($new) : null,
                   $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
               ]);
        } catch (Exception $e) {
            error_log('auditLog error: ' . $e->getMessage());
        }
    }

    // Notify user (in-app)
    protected function notify(int $userId, string $userType, string $title, string $message, string $type = 'system', string $link = ''): void {
        try {
            $db = Database::connect();
            $db->prepare("INSERT INTO notifications (user_id, user_type, title, message, type, link) VALUES (?,?,?,?,?,?)")
               ->execute([$userId, $userType, $title, $message, $type, $link]);
        } catch (Exception $e) {
            error_log('notify error: ' . $e->getMessage());
        }
    }
}

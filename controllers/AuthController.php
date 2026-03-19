<?php
// ─────────────────────────────────────────────────────────
// AUTH CONTROLLER
// Handles: login, logout, forgot password, OTP, reset
// ─────────────────────────────────────────────────────────
class AuthController extends Controller {

    // ── GET /login ──────────────────────────────────────
    public function login(?string $p = null, ?string $s = null): void {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (isset($_SESSION['user'])) {
            $this->redirect($_SESSION['user']['role'] . '/dashboard');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->login_post();
            return;
        }

        $csrf    = $this->generateCsrf();
        $reason  = htmlspecialchars($_GET['reason'] ?? '');
        $this->render('auth/login', compact('csrf', 'reason'), 'auth');
    }

    // ── POST /login ──────────────────────────────────────
    private function login_post(): void {
        $this->verifyCsrf();

        $email    = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?? '');
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) {
            $this->render('auth/login', [
                'csrf'  => $this->generateCsrf(),
                'error' => 'Please enter email and password.',
            ], 'auth');
            return;
        }

        // Rate limiting: 5 failed attempts per IP per 15 minutes
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        if ($this->isRateLimited($ip)) {
            $this->render('auth/login', [
                'csrf'  => $this->generateCsrf(),
                'error' => 'Too many failed attempts. Please wait 15 minutes and try again.',
            ], 'auth');
            return;
        }

        $user = $this->findUserByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $this->logFailedAttempt($ip, $email);
            $this->render('auth/login', [
                'csrf'  => $this->generateCsrf(),
                'error' => 'Invalid email or password.',
            ], 'auth');
            return;
        }

        // Set session
        $_SESSION['user'] = [
            'id'    => $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => $user['role'],
            'photo' => $user['photo'] ?? null,
        ];
        $_SESSION['last_active'] = time();

        // Remember me — 7-day cookie (store user type:id encoded)
        if (!empty($_POST['remember_me'])) {
            $token = bin2hex(random_bytes(32));
            setcookie('remember_token', base64_encode($user['role'] . ':' . $user['id'] . ':' . $token),
                time() + 604800, '/', '', false, true);
        }

        // Log session
        try {
            $db = Database::connect();
            $db->prepare("INSERT INTO user_sessions (session_id, user_id, user_type, ip_address, user_agent)
                          VALUES (?,?,?,?,?)
                          ON DUPLICATE KEY UPDATE last_active = NOW(), is_active = 1")
               ->execute([session_id(), $user['id'], $user['role'], $ip, $_SERVER['HTTP_USER_AGENT'] ?? '']);

            // Update last_login where column exists
            $roleTable = $this->getRoleTable($user['role']);
            if ($roleTable && $this->columnExists($roleTable, 'last_login')) {
                $db->prepare("UPDATE {$roleTable} SET last_login = NOW() WHERE {$this->getRoleIdCol($user['role'])} = ?")
                   ->execute([$user['id']]);
            }
        } catch (Exception $e) {
            error_log('Login session log error: ' . $e->getMessage());
        }

        // Clear failed attempts
        $this->clearFailedAttempts($ip);

        // Redirect to role dashboard (or intended URL)
        $intended = $_SESSION['intended_url'] ?? '';
        unset($_SESSION['intended_url']);
        if ($intended && str_starts_with($intended, '/')) {
            header("Location: {$intended}");
            exit;
        }
        $this->redirect($user['role'] . '/dashboard');
    }

    // ── GET /logout ──────────────────────────────────────
    public function logout(?string $p = null, ?string $s = null): void {
        if (session_status() === PHP_SESSION_NONE) session_start();
        try {
            $db = Database::connect();
            $db->prepare("UPDATE user_sessions SET is_active = 0 WHERE session_id = ?")
               ->execute([session_id()]);
        } catch (Exception $e) {}
        session_destroy();
        setcookie('remember_token', '', time() - 3600, '/');
        header('Location: ' . BASE_URL . '/login');
        exit;
    }

    // ── GET/POST /forgot-password ────────────────────────
    public function forgot_password(?string $p = null, ?string $s = null): void {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $email = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?? '');

            if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->render('auth/forgot_password', [
                    'csrf'  => $this->generateCsrf(),
                    'error' => 'Please enter a valid email address.',
                ], 'auth');
                return;
            }

            $user = $this->findUserByEmail($email);
            // Always show success (don't reveal if email exists)
            if ($user) {
                $otp    = str_pad((string)random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
                $expiry = date('Y-m-d H:i:s', time() + 600); // 10 minutes

                $db = Database::connect();
                // Invalidate previous OTPs
                $db->prepare("UPDATE otp_tokens SET is_used = 1 WHERE email = ?")->execute([$email]);
                $db->prepare("INSERT INTO otp_tokens (email, otp_code, expires_at) VALUES (?,?,?)")
                   ->execute([$email, $otp, $expiry]);

                // Queue OTP email
                require_once APP_ROOT . '/utils/EmailService.php';
                EmailService::queue($email, $user['name'], 'Your OTP for Password Reset', 'otp_reset', [
                    'name' => $user['name'],
                    'otp'  => $otp,
                ], null, 1);
            }

            $_SESSION['otp_email'] = $email;
            $this->flashSuccess('If this email is registered, an OTP has been sent.');
            $this->redirect('verify-otp');
            return;
        }

        $this->render('auth/forgot_password', ['csrf' => $this->generateCsrf()], 'auth');
    }

    // ── GET/POST /verify-otp ─────────────────────────────
    public function verify_otp(?string $p = null, ?string $s = null): void {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $email = $_SESSION['otp_email'] ?? '';
            $code  = trim($_POST['otp'] ?? '');

            $db   = Database::connect();
            $stmt = $db->prepare("SELECT * FROM otp_tokens WHERE email = ? AND otp_code = ? AND is_used = 0 AND expires_at > NOW() ORDER BY created_at DESC LIMIT 1");
            $stmt->execute([$email, $code]);
            $token = $stmt->fetch();

            if (!$token) {
                $this->render('auth/verify_otp', [
                    'csrf'  => $this->generateCsrf(),
                    'error' => 'Invalid or expired OTP. Please try again.',
                    'email' => $email,
                ], 'auth');
                return;
            }

            // Mark token used, set password reset flag
            $db->prepare("UPDATE otp_tokens SET is_used = 1 WHERE token_id = ?")->execute([$token['token_id']]);
            $_SESSION['password_reset_email'] = $email;
            $this->redirect('reset-password');
            return;
        }

        $email = $_SESSION['otp_email'] ?? '';
        $this->render('auth/verify_otp', ['csrf' => $this->generateCsrf(), 'email' => $email], 'auth');
    }

    // ── GET/POST /reset-password ─────────────────────────
    public function reset_password(?string $p = null, ?string $s = null): void {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (empty($_SESSION['password_reset_email'])) {
            $this->redirect('login');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $password  = $_POST['password'] ?? '';
            $confirm   = $_POST['confirm_password'] ?? '';
            $email     = $_SESSION['password_reset_email'];

            // Validate: min 8 chars, 1 uppercase, 1 number
            if (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
                $this->render('auth/reset_password', [
                    'csrf'  => $this->generateCsrf(),
                    'error' => 'Password must be at least 8 characters with one uppercase letter and one number.',
                ], 'auth');
                return;
            }

            if ($password !== $confirm) {
                $this->render('auth/reset_password', [
                    'csrf'  => $this->generateCsrf(),
                    'error' => 'Passwords do not match.',
                ], 'auth');
                return;
            }

            $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

            // Update across all user tables
            $this->updatePasswordByEmail($email, $hash);
            unset($_SESSION['password_reset_email'], $_SESSION['otp_email']);

            $this->flashSuccess('Password reset successfully. Please log in.');
            $this->redirect('login');
            return;
        }

        $this->render('auth/reset_password', ['csrf' => $this->generateCsrf()], 'auth');
    }

    // ── Private Helpers ──────────────────────────────────

    private function findUserByEmail(string $email): array|false {
        $db = Database::connect();

        // [table, idCol, nameCol, photoCol, role, emailCol, passwordCol]
        $tables = [
            ['admin',              'admin_id',  'full_name', 'profile_photo', 'admin',   'email',    'password'],
            ['companies',          'company_id','hr_name',   'logo',          'company', 'hr_email', 'hr_password'],
            ['students',           'student_id','name',      'photo',         'student', 'email',    'password'],
            ['placement_officers', 'officer_id','name',      'photo',         'officer', 'email',    'password'],
            ['alumni_mentors',     'mentor_id', 'name',      'photo',         'mentor',  'email',    'password'],
            ['industry_experts',   'expert_id', 'name',      'photo',         'expert',  'email',    'password'],
        ];

        foreach ($tables as [$table, $idCol, $nameCol, $photoCol, $role, $emailCol, $passCol]) {
            $stmt = $db->prepare("SELECT {$idCol} AS id, {$nameCol} AS name, {$emailCol} AS email,
                                         {$passCol} AS password, {$photoCol} AS photo
                                  FROM {$table} WHERE {$emailCol} = ? LIMIT 1");
            $stmt->execute([$email]);
            if ($row = $stmt->fetch()) {
                $row['role'] = $role;
                return $row;
            }
        }
        return false;
    }

    private function updatePasswordByEmail(string $email, string $hash): void {
        $db = Database::connect();
        // [table, emailCol, passwordCol]
        $tables = [
            ['admin',              'email',    'password'],
            ['companies',          'hr_email', 'hr_password'],
            ['students',           'email',    'password'],
            ['placement_officers', 'email',    'password'],
            ['alumni_mentors',     'email',    'password'],
            ['industry_experts',   'email',    'password'],
        ];
        foreach ($tables as [$table, $emailCol, $passCol]) {
            $db->prepare("UPDATE {$table} SET {$passCol} = ? WHERE {$emailCol} = ?")->execute([$hash, $email]);
        }
    }

    private function isRateLimited(string $ip): bool {
        $db   = Database::connect();
        $stmt = $db->prepare("SELECT COUNT(*) FROM user_activity_logs
                               WHERE ip_address = ? AND action = 'failed_login'
                               AND created_at > DATE_SUB(NOW(), INTERVAL 15 MINUTE)");
        $stmt->execute([$ip]);
        return (int)$stmt->fetchColumn() >= 5;
    }

    private function logFailedAttempt(string $ip, string $email): void {
        try {
            $db = Database::connect();
            $db->prepare("INSERT INTO user_activity_logs (user_id, user_type, action, ip_address)
                          VALUES (0, 'admin', 'failed_login', ?)")
               ->execute([$ip]);
        } catch (Exception $e) {}
    }

    private function clearFailedAttempts(string $ip): void {
        try {
            $db = Database::connect();
            $db->prepare("DELETE FROM user_activity_logs WHERE ip_address = ? AND action = 'failed_login'")
               ->execute([$ip]);
        } catch (Exception $e) {}
    }

    private function getRoleTable(string $role): ?string {
        return match($role) {
            'admin'   => 'admin',
            'company' => 'companies',
            'student' => 'students',
            'officer' => 'placement_officers',
            'mentor'  => 'alumni_mentors',
            'expert'  => 'industry_experts',
            default   => null,
        };
    }

    private function getRoleIdCol(string $role): string {
        return match($role) {
            'admin'   => 'admin_id',
            'company' => 'company_id',
            'student' => 'student_id',
            'officer' => 'officer_id',
            'mentor'  => 'mentor_id',
            'expert'  => 'expert_id',
            default   => 'id',
        };
    }

    private function columnExists(string $table, string $column): bool {
        try {
            $db   = Database::connect();
            $stmt = $db->prepare("SHOW COLUMNS FROM `{$table}` LIKE ?");
            $stmt->execute([$column]);
            return $stmt->fetch() !== false;
        } catch (Exception $e) {
            return false;
        }
    }
}

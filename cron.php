<?php
// ─────────────────────────────────────────────────────────
// CRON JOB — /cron.php
// Run via XAMPP Task Scheduler or manually:
//   php C:/xampp/htdocs/placement/cron.php
//
// Recommended cron (Linux): every 5 min
//   */5 * * * * php /var/www/html/placement/cron.php >> /var/log/placement_cron.log 2>&1
// ─────────────────────────────────────────────────────────

// CLI-only guard
if (PHP_SAPI !== 'cli' && !(isset($_SERVER['HTTP_X_CRON_KEY']) && $_SERVER['HTTP_X_CRON_KEY'] === getenv('CRON_SECRET'))) {
    http_response_code(403);
    exit("Forbidden: cron must run from CLI.\n");
}

define('APP_ROOT', __DIR__);
require_once APP_ROOT . '/config/constants.php';
require_once APP_ROOT . '/config/database.php';
require_once APP_ROOT . '/models/SystemSetting.php';
require_once APP_ROOT . '/utils/EmailService.php';

$db       = Database::connect();
$logLine  = fn(string $msg) => print('[' . date('Y-m-d H:i:s') . '] ' . $msg . "\n");

// ── 1. Process email queue ─────────────────────────────
$logLine('Processing email queue...');
EmailService::processQueue(30);
$logLine('Email queue pass 1 done.');

// ── 2. Close expired job postings ─────────────────────
$expired = $db->exec("UPDATE job_postings SET status='closed' WHERE status='open' AND application_deadline < CURDATE()");
$logLine("Closed expired jobs: {$expired}");

// ── 3. Send interview reminder emails (1 day before) ──
$interviewStmt = $db->query("
    SELECT i.*, s.name AS student_name, s.email, c.name AS company_name, j.job_title
    FROM interviews i
    JOIN students s ON i.student_id = s.student_id
    JOIN companies c ON i.company_id = c.company_id
    JOIN applications a ON i.application_id = a.application_id
    JOIN job_postings j ON a.job_id = j.job_id
    WHERE i.interview_date = CURDATE() + INTERVAL 1 DAY
      AND i.status = 'Scheduled'
      AND i.reminder_sent = 0
");
$interviews = $interviewStmt->fetchAll(PDO::FETCH_ASSOC);
$reminded   = 0;
foreach ($interviews as $iw) {
    EmailService::queue($iw['email'], $iw['student_name'], 'Interview Reminder Tomorrow!', 'interview_reminder', [
        'name'        => $iw['student_name'],
        'company'     => $iw['company_name'],
        'job_title'   => $iw['job_title'],
        'date'        => $iw['interview_date'],
        'time'        => $iw['interview_time'],
        'mode'        => $iw['interview_mode'],
        'link'        => $iw['meeting_link'],
    ]);
    $db->prepare("UPDATE interviews SET reminder_sent=1 WHERE interview_id=?")->execute([$iw['interview_id']]);
    $reminded++;
}
$logLine("Interview reminders queued: {$reminded}");

// ── 4. Auto-expire OTP tokens ─────────────────────────
$db->exec("DELETE FROM password_reset_tokens WHERE expires_at < NOW()");
$logLine("Expired OTPs cleaned.");

// ── 5. Maintenance: prune old logs > 90 days ──────────
$pruned = $db->exec("DELETE FROM user_activity_logs WHERE created_at < NOW() - INTERVAL 90 DAY");
$logLine("Pruned audit logs: {$pruned} rows.");

// ── 6. Process new queued emails ──────────────────────
$logLine('Second pass email processing...');
EmailService::processQueue(20);
$logLine('Email queue pass 2 done.');

$logLine("Cron complete.\n");

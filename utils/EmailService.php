<?php
// ─────────────────────────────────────────────────────────
// EMAIL SERVICE — Queue-based PHPMailer wrapper
// ─────────────────────────────────────────────────────────
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailerException;

class EmailService {

    // Queue an email (does NOT send immediately — cron processes queue)
    public static function queue(
        string  $toEmail,
        string  $toName,
        string  $subject,
        string  $template,
        array   $data       = [],
        ?string $attachment = null,
        int     $priority   = 5
    ): void {
        try {
            $db = Database::connect();
            $db->prepare("INSERT INTO email_queue (to_email, to_name, subject, template, template_data, attachment, priority)
                          VALUES (?,?,?,?,?,?,?)")
               ->execute([$toEmail, $toName, $subject, $template, json_encode($data), $attachment, $priority]);
        } catch (Exception $e) {
            error_log('EmailService::queue error: ' . $e->getMessage());
        }
    }

    // Send up to $limit queued emails — called by cron.php every minute
    public static function processQueue(int $limit = 10): void {
        $db   = Database::connect();
        $stmt = $db->prepare("SELECT * FROM email_queue WHERE status = 'queued' AND attempts < 3
                               ORDER BY priority ASC, created_at ASC LIMIT ?");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll();

        foreach ($rows as $row) {
            $data   = json_decode($row['template_data'] ?? '[]', true) ?: [];
            $result = self::sendNow(
                $row['to_email'], $row['to_name'],
                $row['subject'], $row['template'],
                $data, $row['attachment']
            );
            $status = $result ? 'sent' : 'failed';
            $db->prepare("UPDATE email_queue SET status = ?, attempts = attempts + 1, sent_at = NOW() WHERE queue_id = ?")
               ->execute([$status, $row['queue_id']]);

            $db->prepare("INSERT INTO email_logs (recipient_email, subject, template_used, status) VALUES (?,?,?,?)")
               ->execute([$row['to_email'], $row['subject'], $row['template'], $status]);
        }
    }

    // Send immediately via PHPMailer SMTP
    private static function sendNow(
        string  $toEmail, string $toName,
        string  $subject, string $template,
        array   $data = [],
        ?string $attachment = null
    ): bool {
        $settings = SystemSetting::getAll();

        // Skip if email notifications are disabled
        if (($settings['email_notifications'] ?? 'true') !== 'true') {
            return true;
        }

        // Skip if SMTP not configured
        if (empty($settings['smtp_host']) || empty($settings['smtp_user'])) {
            error_log("EmailService: SMTP not configured. Skipping email to {$toEmail}");
            return true;
        }

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = $settings['smtp_host'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $settings['smtp_user'];
            $mail->Password   = $settings['smtp_pass'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = (int)($settings['smtp_port'] ?? 587);

            $mail->setFrom($settings['smtp_user'], $settings['smtp_from_name'] ?? 'Placement Portal');
            $mail->addAddress($toEmail, $toName);
            $mail->isHTML(true);
            $mail->Subject    = $subject;
            $mail->Body       = self::renderTemplate($template, $data);
            $mail->AltBody    = strip_tags($mail->Body);

            if ($attachment && file_exists($attachment)) {
                $mail->addAttachment($attachment);
            }

            $mail->send();
            return true;
        } catch (MailerException $e) {
            error_log("EmailService::sendNow failed to {$toEmail}: " . $e->getMessage());
            return false;
        }
    }

    // Render an email template from views/emails/*.php
    private static function renderTemplate(string $template, array $data): string {
        extract($data);
        $siteName   = SystemSetting::get('site_name', 'Smart Placement Portal');
        $collegeName = SystemSetting::get('college_name', 'Your College');
        ob_start();
        $tplFile = APP_ROOT . "/views/emails/{$template}.php";
        if (file_exists($tplFile)) {
            require $tplFile;
        } else {
            echo "<p>Email template '{$template}' not found.</p>";
        }
        return ob_get_clean();
    }
}

<?php
// ─────────────────────────────────────────────────────────
// FILE UPLOADER — MIME-validated, UUID-renamed uploads
// ─────────────────────────────────────────────────────────
class FileUploader {

    private static array $allowedTypes = [
        'logo'         => ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
        'photo'        => ['image/jpeg', 'image/png', 'image/webp'],
        'resume'       => ['application/pdf'],
        'offer_letter' => ['application/pdf'],
        'certificate'  => ['application/pdf', 'image/jpeg', 'image/png'],
        'document'     => ['application/pdf', 'image/jpeg', 'image/png'],
        'csv'          => ['text/csv', 'text/plain', 'application/vnd.ms-excel', 'application/octet-stream'],
    ];

    private static array $maxSizeMB = [
        'logo'         => MAX_LOGO_MB,
        'photo'        => MAX_PHOTO_MB,
        'resume'       => MAX_RESUME_MB,
        'offer_letter' => MAX_OFFER_LETTER_MB,
        'certificate'  => MAX_CERT_MB,
        'document'     => MAX_CERT_MB,
        'csv'          => 5,
    ];

    public static function upload(array $file, string $type, string $subdir): array {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            $msg = match($file['error'] ?? -1) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'File too large.',
                UPLOAD_ERR_NO_FILE => 'No file selected.',
                default => 'Upload error (code ' . ($file['error'] ?? '?') . ').',
            };
            return ['success' => false, 'error' => $msg];
        }

        // Validate MIME type via finfo (not $_FILES['type'])
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($file['tmp_name']);
        $allowed = self::$allowedTypes[$type] ?? [];

        if (!in_array($mime, $allowed)) {
            return ['success' => false, 'error' => "Invalid file type ({$mime}). Allowed: " . implode(', ', $allowed)];
        }

        // Validate size
        $maxMB = self::$maxSizeMB[$type] ?? 5;
        if ($file['size'] > $maxMB * 1024 * 1024) {
            return ['success' => false, 'error' => "File too large. Maximum size: {$maxMB}MB."];
        }

        // Sanitize extension
        $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = bin2hex(random_bytes(16)) . '.' . $ext;

        // Create directory if needed
        $destDir = UPLOAD_PATH . ltrim($subdir, '/') . '/';
        if (!is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        $destPath = $destDir . $filename;
        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            return ['success' => false, 'error' => 'Failed to move uploaded file. Check folder permissions.'];
        }

        // Relative path for DB storage
        $relativePath = 'uploads/' . ltrim($subdir, '/') . '/' . $filename;
        return ['success' => true, 'path' => $relativePath, 'filename' => $filename, 'mime' => $mime];
    }

    // Delete a file by its relative path
    public static function delete(string $relativePath): bool {
        $full = APP_ROOT . '/' . ltrim($relativePath, '/');
        if ($full && file_exists($full)) {
            return unlink($full);
        }
        return false;
    }
}

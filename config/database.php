<?php
// ─────────────────────────────────────────────────────────
// DATABASE — PDO Singleton
// ─────────────────────────────────────────────────────────
class Database {
    private static ?PDO $instance = null;

    public static function connect(): PDO {
        if (self::$instance === null) {
            $host   = 'localhost';
            $dbname = 'placement_db';
            $user   = 'root';
            $pass   = '';          // Default XAMPP: no password
            $dsn    = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";

            try {
                self::$instance = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                error_log('DB Connection Error: ' . $e->getMessage());
                http_response_code(500);
                die('<h2 style="font-family:sans-serif;color:#c00">Database connection failed. Please ensure MySQL is running in XAMPP.</h2>');
            }
        }
        return self::$instance;
    }

    // Prevent cloning/unserialization
    private function __clone() {}
    public function __wakeup(): void {}
}

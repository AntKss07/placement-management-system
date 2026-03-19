<?php
// ─────────────────────────────────────────────────────────
// SYSTEM SETTING MODEL — cached key/value store
// ─────────────────────────────────────────────────────────
class SystemSetting extends Model {
    protected string $table      = 'system_settings';
    protected string $primaryKey = 'setting_id';

    private static array $cache = [];

    public static function get(string $key, mixed $default = null): mixed {
        if (!isset(self::$cache[$key])) {
            try {
                $db   = Database::connect();
                $stmt = $db->prepare("SELECT setting_value FROM system_settings WHERE setting_key = ? LIMIT 1");
                $stmt->execute([$key]);
                $row  = $stmt->fetchColumn();
                self::$cache[$key] = ($row !== false) ? $row : $default;
            } catch (Exception $e) {
                return $default;
            }
        }
        return self::$cache[$key];
    }

    public static function getAll(): array {
        try {
            $db   = Database::connect();
            $rows = $db->query("SELECT setting_key, setting_value FROM system_settings")->fetchAll();
            $out  = [];
            foreach ($rows as $row) {
                self::$cache[$row['setting_key']] = $row['setting_value'];
                $out[$row['setting_key']]         = $row['setting_value'];
            }
            return $out;
        } catch (Exception $e) {
            return [];
        }
    }

    public static function set(string $key, string $value): void {
        $db = Database::connect();
        $db->prepare("UPDATE system_settings SET setting_value = ?, updated_at = NOW() WHERE setting_key = ?")
           ->execute([$value, $key]);
        self::$cache[$key] = $value;
    }

    public static function clearCache(): void {
        self::$cache = [];
    }
}

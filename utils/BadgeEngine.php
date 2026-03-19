<?php
// ─────────────────────────────────────────────────────────
// BADGE ENGINE — Gamification: XP + badges + levels
// ─────────────────────────────────────────────────────────
class BadgeEngine {

    private static array $badges = [
        'Profile Champion' => ['desc' => '100% profile complete',          'icon' => '🏆', 'tier' => 'Gold',      'xp' => 100],
        'Early Bird'       => ['desc' => 'First to apply for a job',       'icon' => '⚡', 'tier' => 'Gold',      'xp' => 50],
        'Skill Master'     => ['desc' => 'Completed 5 skill assessments',  'icon' => '📚', 'tier' => 'Silver',    'xp' => 75],
        'Hired'            => ['desc' => 'Got placed in a company',        'icon' => '🎯', 'tier' => 'Legendary', 'xp' => 500],
        'Resume Ready'     => ['desc' => 'Uploaded your resume',           'icon' => '📄', 'tier' => 'Bronze',    'xp' => 25],
        'Assessment Ace'   => ['desc' => 'Scored 90%+ on a skill test',   'icon' => '🌟', 'tier' => 'Platinum',  'xp' => 150],
        'Explorer'         => ['desc' => 'Applied to 5+ companies',        'icon' => '🗺️','tier' => 'Silver',   'xp' => 60],
        'Speed Demon'      => ['desc' => 'Applied within 1h of posting',  'icon' => '💨', 'tier' => 'Gold',      'xp' => 80],
        'Connector'        => ['desc' => 'Had 3+ mentor sessions',         'icon' => '🤝', 'tier' => 'Silver',    'xp' => 60],
        'Perfect Score'    => ['desc' => '100/100 on an assessment',       'icon' => '💯', 'tier' => 'Legendary', 'xp' => 200],
        'Profile Starter'  => ['desc' => 'Completed 50% of your profile',  'icon' => '🚀', 'tier' => 'Bronze',    'xp' => 30],
        'Networker'        => ['desc' => 'Connected with an alumni mentor', 'icon' => '🌐', 'tier' => 'Bronze',    'xp' => 20],
    ];

    // Award a badge (idempotent — won't duplicate)
    public static function award(
        int     $studentId,
        string  $badgeName,
        ?string $desc = null,
        ?string $icon = null,
        ?string $tier = null,
        ?int    $xp   = null
    ): bool {
        $db = Database::connect();

        // Check if already earned
        $stmt = $db->prepare("SELECT 1 FROM student_achievements WHERE student_id = ? AND badge_name = ?");
        $stmt->execute([$studentId, $badgeName]);
        if ($stmt->fetchColumn()) return false;

        $def = self::$badges[$badgeName] ?? [];
        $finalDesc = $desc ?? ($def['desc'] ?? '');
        $finalIcon = $icon ?? ($def['icon'] ?? '⭐');
        $finalTier = $tier ?? ($def['tier'] ?? 'Bronze');
        $finalXp   = $xp  ?? ($def['xp']   ?? 25);

        $db->prepare("INSERT INTO student_achievements (student_id, badge_name, badge_description, badge_icon, badge_tier, xp_awarded)
                      VALUES (?,?,?,?,?,?)")
           ->execute([$studentId, $badgeName, $finalDesc, $finalIcon, $finalTier, $finalXp]);

        // Add XP
        self::addXp($studentId, $finalXp, "Badge earned: {$badgeName}");

        // In-app notification
        $db->prepare("INSERT INTO notifications (user_id, user_type, title, message, type)
                      VALUES (?,?,?,?,?)")
           ->execute([$studentId, 'student', "🏅 Badge Unlocked: {$badgeName}", $finalDesc, 'achievement']);

        return true;
    }

    // Add XP and recalculate level
    public static function addXp(int $studentId, int $xp, string $reason = ''): void {
        $db = Database::connect();
        $db->prepare("UPDATE students SET total_xp = total_xp + ? WHERE student_id = ?")
           ->execute([$xp, $studentId]);

        $total = (int)$db->prepare("SELECT total_xp FROM students WHERE student_id = ?")
                         ->execute([$studentId]) ? 0 : 0;

        $stmt  = $db->prepare("SELECT total_xp FROM students WHERE student_id = ?");
        $stmt->execute([$studentId]);
        $total = (int)$stmt->fetchColumn();

        $level = self::getLevel($total);
        $db->prepare("UPDATE students SET level_name = ? WHERE student_id = ?")
           ->execute([$level, $studentId]);
    }

    public static function getLevel(int $xp): string {
        return match(true) {
            $xp >= XP_LEGEND      => 'Legend',
            $xp >= XP_ELITE       => 'Elite',
            $xp >= XP_PRO         => 'Pro',
            $xp >= XP_ACHIEVER    => 'Achiever',
            $xp >= XP_RISING_STAR => 'Rising Star',
            default               => 'Fresher',
        };
    }

    // Auto-check all trigger conditions for a student
    public static function checkAll(int $studentId): void {
        $db   = Database::connect();
        $stmt = $db->prepare("SELECT * FROM students WHERE student_id = ?");
        $stmt->execute([$studentId]);
        $student = $stmt->fetch();
        if (!$student) return;

        // Profile Champion
        if ((int)($student['profile_completion'] ?? 0) >= 100) self::award($studentId, 'Profile Champion');
        if ((int)($student['profile_completion'] ?? 0) >= 50)  self::award($studentId, 'Profile Starter');

        // Resume Ready
        if (!empty($student['resume_path'])) self::award($studentId, 'Resume Ready');

        // Skill Master: completed 5+ assessments
        $cnt = (int)$db->query("SELECT COUNT(*) FROM skill_assessments WHERE student_id = {$studentId}")->fetchColumn();
        if ($cnt >= 5) self::award($studentId, 'Skill Master');

        // Explorer: applied to 5+ companies
        $cmpCnt = (int)$db->query("SELECT COUNT(DISTINCT company_id) FROM applications WHERE student_id = {$studentId}")->fetchColumn();
        if ($cmpCnt >= 5) self::award($studentId, 'Explorer');

        // Connector: 3+ mentor sessions
        $sessCnt = (int)$db->query("SELECT COUNT(*) FROM mentor_sessions WHERE student_id = {$studentId} AND status = 'completed'")->fetchColumn();
        if ($sessCnt >= 3) self::award($studentId, 'Connector');
    }

    public static function getBadgeList(): array {
        return self::$badges;
    }
}

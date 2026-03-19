<?php
// ─────────────────────────────────────────────────────────
// RECOMMENDATION ENGINE — AI-like job matching
// ─────────────────────────────────────────────────────────
class RecommendationEngine {

    public static function getTopJobs(int $studentId, int $limit = 3): array {
        $db    = Database::connect();
        $stmt  = $db->prepare("SELECT * FROM students WHERE student_id = ?");
        $stmt->execute([$studentId]);
        $student = $stmt->fetch();
        if (!$student) return [];

        $skillStmt = $db->prepare("SELECT skill_name FROM student_skills WHERE student_id = ?");
        $skillStmt->execute([$studentId]);
        $skillNames = array_map('strtolower', array_column($skillStmt->fetchAll(), 'skill_name'));

        $jobs = $db->query("
            SELECT j.*, c.name AS company_name, c.logo AS company_logo
            FROM job_postings j
            JOIN companies c ON j.company_id = c.company_id
            WHERE j.status = 'open' AND j.remaining_vacancies > 0
              AND j.application_deadline >= CURDATE()
        ")->fetchAll();

        $scored = [];
        foreach ($jobs as $job) {
            // Skip already applied
            $appStmt = $db->prepare("SELECT 1 FROM applications WHERE job_id = ? AND student_id = ?");
            $appStmt->execute([$job['job_id'], $studentId]);
            if ($appStmt->fetchColumn()) continue;

            $check = EligibilityEngine::check($student, $job['company_id'], $job['job_id']);
            if (!$check['eligible']) continue;

            $score = 0;

            // Eligibility score (40%)
            $score += $check['score'] * 0.40;

            // Skill match (30%)
            $required = json_decode($job['required_skills'] ?? '[]', true) ?: [];
            if (!empty($required)) {
                $matched = count(array_intersect($skillNames, array_map('strtolower', $required)));
                $score  += ($matched / count($required)) * 30;
            } else {
                $score += 15; // No specific skills required — neutral
            }

            // Package fit (15%)
            $minPkg = (float)($job['package_min'] ?? 0);
            if ($minPkg >= 500000)     $score += 15;
            elseif ($minPkg >= 300000) $score += 8;
            else                       $score += 3;

            // Urgency — closing soon (15%)
            $daysLeft = (strtotime($job['application_deadline']) - time()) / 86400;
            if ($daysLeft <= 3)      $score += 15;
            elseif ($daysLeft <= 7)  $score += 10;
            elseif ($daysLeft <= 14) $score += 5;

            $job['match_score']    = (int) round($score);
            $job['match_reasons']  = self::buildReasons($check['score'], count($required) > 0 ? count(array_intersect($skillNames, array_map('strtolower', $required))) : -1, $daysLeft);
            $scored[] = $job;
        }

        usort($scored, fn($a, $b) => $b['match_score'] <=> $a['match_score']);
        return array_slice($scored, 0, $limit);
    }

    private static function buildReasons(int $eligScore, int $skillMatches, float $daysLeft): array {
        $r = [];
        if ($eligScore >= 80)  $r[] = 'Strong eligibility match';
        if ($skillMatches > 0) $r[] = "{$skillMatches} skill(s) matched";
        if ($daysLeft <= 7)    $r[] = 'Closing soon — apply now!';
        return $r;
    }
}

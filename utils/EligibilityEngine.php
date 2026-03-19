<?php
// ─────────────────────────────────────────────────────────
// ELIGIBILITY ENGINE — Check student vs company criteria
// ─────────────────────────────────────────────────────────
class EligibilityEngine {

    public static function check(array $student, int $companyId, ?int $jobId = null): array {
        $db = Database::connect();

        // Use job-specific eligibility if available, else company eligibility
        $criteria = null;
        if ($jobId) {
            $stmt = $db->prepare("SELECT * FROM job_specific_eligibility WHERE job_id = ?");
            $stmt->execute([$jobId]);
            $criteria = $stmt->fetch() ?: null;
        }
        if (!$criteria) {
            $stmt = $db->prepare("SELECT * FROM company_eligibility WHERE company_id = ?");
            $stmt->execute([$companyId]);
            $criteria = $stmt->fetch() ?: null;
        }

        // No criteria set — everyone is eligible
        if (!$criteria) {
            return ['eligible' => true, 'score' => 100, 'details' => [], 'failReasons' => [], 'suggestions' => []];
        }

        $details     = [];
        $failReasons = [];
        $suggestions = [];

        // 10th percentage
        $details[] = self::checkNumeric('10th %', $student['tenth_percentage'], (float)$criteria['min_10th'],
            $failReasons, $suggestions, 'Ensure 10th marks meet minimum requirement.');

        // 12th percentage
        $details[] = self::checkNumeric('12th %', $student['twelfth_percentage'], (float)$criteria['min_12th'],
            $failReasons, $suggestions, 'Ensure 12th marks meet minimum requirement.');

        // CGPA
        $details[] = self::checkNumeric('CGPA', $student['cgpa'], (float)$criteria['min_cgpa'],
            $failReasons, $suggestions, 'Improve CGPA to meet minimum requirement.');

        // Arrears
        $maxArrears = (int)$criteria['max_arrears'];
        $curArrears = (int)($student['current_arrears'] ?? 0);
        $arrearPassed = $curArrears <= $maxArrears;
        $details[] = ['criterion' => 'Current Arrears', 'required' => $maxArrears, 'actual' => $curArrears, 'passed' => $arrearPassed];
        if (!$arrearPassed) {
            $failReasons[] = "You have {$curArrears} active arrear(s). Maximum allowed: {$maxArrears}.";
            $suggestions[] = 'Clear your active arrear(s) to unlock this opportunity.';
        }

        // Department
        $allowed = json_decode($criteria['allowed_departments'] ?? '[]', true) ?: [];
        if (!empty($allowed)) {
            $deptPassed = in_array($student['department'], $allowed);
            $details[]  = ['criterion' => 'Department', 'required' => implode(', ', $allowed), 'actual' => $student['department'], 'passed' => $deptPassed];
            if (!$deptPassed) {
                $failReasons[] = "Your department ({$student['department']}) is not in the allowed list: " . implode(', ', $allowed) . '.';
            }
        }

        // Age check
        if (!empty($student['dob'])) {
            $age = (int) date_diff(date_create($student['dob']), date_create('today'))->y;
            $minAge = (int)($criteria['min_age'] ?? 18);
            $maxAge = (int)($criteria['max_age'] ?? 30);
            if ($minAge > 0 || $maxAge > 0) {
                $agePassed = ($age >= $minAge && $age <= $maxAge);
                $details[] = ['criterion' => 'Age', 'required' => "{$minAge}–{$maxAge}", 'actual' => $age, 'passed' => $agePassed];
                if (!$agePassed) {
                    $failReasons[] = "Age {$age} is outside the allowed range {$minAge}–{$maxAge}.";
                }
            }
        }

        // Gap years
        $gapAllowed = (int)($criteria['gap_years_allowed'] ?? 0);
        $gapActual  = (int)($student['gap_years'] ?? 0);
        if ($gapActual > $gapAllowed) {
            $details[] = ['criterion' => 'Gap Years', 'required' => $gapAllowed, 'actual' => $gapActual, 'passed' => false];
            $failReasons[] = "You have {$gapActual} gap year(s). Maximum allowed: {$gapAllowed}.";
            $suggestions[] = 'Gap years policy restricts eligibility for this company.';
        }

        $eligible     = empty($failReasons);
        $passedCount  = count(array_filter($details, fn($d) => $d['passed'] ?? false));
        $total        = count($details);
        $score        = $total > 0 ? (int) round(($passedCount / $total) * 100) : 100;

        return compact('eligible', 'score', 'details', 'failReasons', 'suggestions');
    }

    private static function checkNumeric(
        string $label, float|null $actual, float $required,
        array &$failReasons, array &$suggestions, string $suggestion
    ): array {
        $actual = (float)($actual ?? 0);
        $passed = $actual >= $required;
        if (!$passed) {
            $failReasons[] = "Your {$label} ({$actual}) is below the required minimum ({$required}).";
            $suggestions[] = $suggestion;
        }
        return ['criterion' => $label, 'required' => $required, 'actual' => $actual, 'passed' => $passed];
    }

    // Check eligibility for all active companies for one student
    public static function checkAll(array $student): array {
        $db        = Database::connect();
        $companies = $db->query("SELECT company_id, name FROM companies WHERE status = 'active'")->fetchAll();
        $results   = [];
        foreach ($companies as $c) {
            $results[$c['company_id']] = array_merge(
                self::check($student, $c['company_id']),
                ['company_name' => $c['name']]
            );
        }
        return $results;
    }
}

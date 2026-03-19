<?php
// ─────────────────────────────────────────────────────────
// RESUME ANALYSER — PDF parsing + scoring utility
// Requires: smalot/pdfparser (via Composer)
// ─────────────────────────────────────────────────────────
use Smalot\PdfParser\Parser;

class ResumeAnalyser {

    private static array $scoringRubric = [
        'contact_info'   => ['weight' => 10, 'keywords' => []],
        'summary'        => ['weight' => 10, 'keywords' => ['summary','objective','about','profile']],
        'education'      => ['weight' => 15, 'keywords' => ['education','degree','university','college','cgpa','gpa','bachelor','master']],
        'experience'     => ['weight' => 15, 'keywords' => ['experience','internship','work','project','intern','worked','developed']],
        'skills'         => ['weight' => 20, 'keywords' => ['skills','technologies','proficient','expertise','programming','languages']],
        'projects'       => ['weight' => 10, 'keywords' => ['project','built','created','developed','deployed','github']],
        'certifications' => ['weight' => 10, 'keywords' => ['certification','certified','certificate','course']],
        'online_presence'=> ['weight' => 5,  'keywords' => ['linkedin','github','portfolio','website','behance']],
        'formatting'     => ['weight' => 5,  'keywords' => []],
    ];

    private static array $techSkillKeywords = [
        'php','python','java','javascript','typescript','react','angular','vue','nodejs','mysql',
        'mongodb','postgresql','docker','kubernetes','aws','azure','git','html','css','bootstrap',
        'laravel','django','spring','tensorflow','pytorch','machine learning','deep learning',
        'data science','sql','nosql','rest api','graphql','c++','c#','golang','swift',
    ];

    public static function analyse(string $pdfPath): array {
        try {
            $parser = new Parser();
            $pdf    = $parser->parseFile($pdfPath);
            $text   = strtolower($pdf->getText());
        } catch (\Exception $e) {
            error_log('ResumeAnalyser parse error: ' . $e->getMessage());
            return self::emptyResult('Could not parse the PDF. Please ensure it is a text-based PDF, not a scanned image.');
        }

        $sections     = [];
        $sectionScore = 0;
        $missing      = [];

        // Check contact info
        $hasEmail = preg_match('/[\w\.-]+@[\w\.-]+\.\w+/', $text);
        $hasPhone = preg_match('/(\+?\d[\d\s\-]{7,14}|\d{10})/', $text);
        if ($hasEmail && $hasPhone) { $sections['contact_info'] = true; $sectionScore += 10; }
        else { $sections['contact_info'] = false; $missing[] = 'Contact information (email + phone)'; }

        // Check each rubric section
        foreach (self::$scoringRubric as $section => $cfg) {
            if ($section === 'contact_info') continue;
            if ($section === 'formatting') {
                // Check for bullets, numbers — simple formatting indicator
                $hasBullets = preg_match('/[•\-\*]\s+\w/', $text);
                $hasNumbers = preg_match('/\d+\.\s+\w/', $text);
                if ($hasBullets || $hasNumbers) { $sections[$section] = true; $sectionScore += $cfg['weight']; }
                else { $sections[$section] = false; $missing[] = 'Proper formatting (bullet points)'; }
                continue;
            }
            $found = false;
            foreach ($cfg['keywords'] as $kw) {
                if (str_contains($text, $kw)) { $found = true; break; }
            }
            $sections[$section] = $found;
            if ($found) {
                $sectionScore += $cfg['weight'];
            } else {
                $missing[] = ucwords(str_replace('_',' ', $section)) . ' section';
            }
        }

        // Tech skills found
        $foundSkills = [];
        foreach (self::$techSkillKeywords as $skill) {
            if (str_contains($text, $skill)) $foundSkills[] = ucfirst($skill);
        }

        // Grade
        $score = min(100, $sectionScore);
        $grade = match(true) {
            $score >= 90 => ['label' => 'Excellent', 'color' => 'success'],
            $score >= 75 => ['label' => 'Good',      'color' => 'info'],
            $score >= 60 => ['label' => 'Average',   'color' => 'warning'],
            default      => ['label' => 'Needs Work', 'color' => 'danger'],
        };

        // Tips based on missing sections
        $tips = self::generateTips($missing, $foundSkills, $score);

        // Word count (approximate)
        $wordCount = str_word_count($text);

        return [
            'score'        => $score,
            'grade'        => $grade,
            'sections'     => $sections,
            'missing'      => $missing,
            'found_skills' => $foundSkills,
            'tips'         => $tips,
            'word_count'   => $wordCount,
            'ats_friendly' => ($score >= 70 && $hasEmail && count($foundSkills) >= 3),
            'parse_error'  => null,
        ];
    }

    private static function generateTips(array $missing, array $foundSkills, int $score): array {
        $tips = [];
        if (in_array('Summary section', $missing)) $tips[] = '📝 Add a concise professional summary (3–4 lines) at the top.';
        if (in_array('Certifications section', $missing)) $tips[] = '🏅 List certifications from Coursera, Udemy, or Google to stand out.';
        if (count($foundSkills) < 5) $tips[] = '💡 Add more technical skills — at least 8–10 relevant keywords for ATS.';
        if (in_array('Online presence (LinkedIn/GitHub)', $missing)) $tips[] = '🔗 Include your LinkedIn and GitHub profile URLs.';
        if (in_array('Projects section', $missing)) $tips[] = '🛠️ Add at least 2 projects with tech stack and a GitHub link.';
        if ($score < 70) $tips[] = '⚠️ Your resume may not pass ATS filters. Add more keywords from job descriptions.';
        if (empty($tips)) $tips[] = '✅ Your resume looks strong! Consider tailoring it specifically for each job.';
        return $tips;
    }

    private static function emptyResult(string $error): array {
        return ['score' => 0, 'grade' => ['label'=>'Error','color'=>'danger'], 'sections' => [], 'missing' => [], 'found_skills' => [], 'tips' => [$error], 'word_count' => 0, 'ats_friendly' => false, 'parse_error' => $error];
    }
}

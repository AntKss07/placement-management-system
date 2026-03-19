<!-- views/student/assessments/results.php -->
<?php
$pct = ($attempt['total_questions'] ?? 0) > 0
    ? round($attempt['correct_answers'] / $attempt['total_questions'] * 100)
    : 0;
$passed = $pct >= ($attempt['passing_score'] ?? 60);
$sc = $pct >= 80 ? '#10B981' : ($pct >= 60 ? '#F59E0B' : '#EF4444');
?>
<div class="row g-4 justify-content-center">
    <div class="col-lg-7" data-aos="fade-up">
        <!-- Result card -->
        <div class="chart-card mb-4 p-5 text-center">
            <div class="mb-4">
                <i class="bi bi-<?= $passed ? 'trophy-fill text-warning' : 'x-circle-fill text-danger' ?> display-1"></i>
            </div>
            <h3 class="fw-bold mb-1"><?= $passed ? 'Congratulations!' : 'Better luck next time!' ?></h3>
            <p class="text-muted mb-4"><?= htmlspecialchars($attempt['skill_name']??'') ?> Assessment</p>

            <!-- Score ring -->
            <div style="position:relative;width:140px;height:140px;margin:0 auto 1.5rem">
                <svg viewBox="0 0 36 36" style="width:140px;height:140px;transform:rotate(-90deg)">
                    <circle cx="18" cy="18" r="15" fill="none" stroke="rgba(148,163,184,0.1)" stroke-width="2.5"/>
                    <circle cx="18" cy="18" r="15" fill="none" stroke="<?=$sc?>" stroke-width="2.5" stroke-dasharray="<?= round($pct/100*94.2,1) ?> 94.2"/>
                </svg>
                <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);color:<?=$sc?>">
                    <div class="fw-bold" style="font-size:2rem"><?=$pct?>%</div>
                    <div class="text-muted small">Score</div>
                </div>
            </div>

            <div class="row g-3 text-center mb-4">
                <div class="col-4">
                    <div class="text-success fw-bold fs-4"><?= $attempt['correct_answers']??0 ?></div>
                    <div class="text-muted small">Correct</div>
                </div>
                <div class="col-4">
                    <div class="text-danger fw-bold fs-4"><?= ($attempt['total_questions']??0) - ($attempt['correct_answers']??0) ?></div>
                    <div class="text-muted small">Wrong</div>
                </div>
                <div class="col-4">
                    <div class="text-muted fw-bold fs-4"><?= $attempt['total_questions']??0 ?></div>
                    <div class="text-muted small">Total</div>
                </div>
            </div>

            <?php if (!empty($attempt['xp_earned'])): ?>
                <div class="alert border-0 mb-3" style="background:rgba(124,58,237,0.1);border-color:rgba(124,58,237,0.3)!important">
                    <i class="bi bi-star-fill text-purple me-2" style="color:#7C3AED"></i>
                    <strong>+<?= $attempt['xp_earned'] ?> XP earned!</strong>
                </div>
            <?php endif; ?>

            <div class="d-flex gap-3 justify-content-center">
                <a href="/placement/student/assessments/take?category=<?= urlencode($attempt['skill_name']??'') ?>" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-repeat me-2"></i>Retake Test
                </a>
                <a href="/placement/student/assessments" class="btn btn-primary">
                    <i class="bi bi-grid me-2"></i>All Tests
                </a>
            </div>
        </div>

        <!-- Question review -->
        <?php if (!empty($reviewData)): ?>
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-list-check me-2"></i>Answer Review</span></div>
            <div class="chart-body p-3">
                <?php foreach ($reviewData as $qi => $q): ?>
                    <?php $correct = ($q['given'] === $q['correct']); ?>
                    <div class="mb-3 p-3 rounded" style="background:<?=$correct?'rgba(16,185,129,0.07)':'rgba(239,68,68,0.07)'?>;border:1px solid <?=$correct?'rgba(16,185,129,0.2)':'rgba(239,68,68,0.2)'?>">
                        <div class="d-flex gap-2 mb-1">
                            <span class="badge bg-<?=$correct?'success':'danger' ?>"><?=$correct?'✓':'✗'?></span>
                            <strong class="small">Q<?=$qi+1?>. <?= htmlspecialchars($q['question_text']) ?></strong>
                        </div>
                        <div class="small text-muted">Your answer: <strong class="<?=$correct?'text-success':'text-danger'?>"><?= htmlspecialchars($q['given']??'—') ?></strong></div>
                        <?php if (!$correct): ?><div class="small text-muted">Correct answer: <strong class="text-success"><?= htmlspecialchars($q['correct']) ?></strong></div><?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
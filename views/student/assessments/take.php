<!-- views/student/assessments/take.php -->
<?php
$category = htmlspecialchars($_GET['category'] ?? 'General');
$questions = $questions ?? [];
$total = count($questions);
?>
<div class="row g-4 justify-content-center">
    <div class="col-lg-8" data-aos="fade-up">
        <?php if (empty($questions)): ?>
            <div class="chart-card p-5 text-center">
                <i class="bi bi-clipboard-x display-4 text-muted d-block mb-3 opacity-25"></i>
                <h5>No questions available for <?= $category ?></h5>
                <p class="text-muted small">Questions for this category are being prepared. Check back soon!</p>
                <a href="/placement/student/assessments" class="btn btn-primary mt-2">Back to Tests</a>
            </div>
        <?php else: ?>
        <!-- Timer + header -->
        <div class="chart-card mb-4 p-3 d-flex justify-content-between align-items-center">
            <div><span class="fw-bold"><?= $category ?> Test</span> <span class="text-muted small ms-2"><?= $total ?> questions</span></div>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-alarm text-warning"></i>
                <span class="fw-bold text-warning" id="timer">30:00</span>
            </div>
        </div>

        <form method="POST" action="/placement/student/assessments/submit" id="testForm">
            <input type="hidden" name="csrf_token" value="<?= $csrf ?? '' ?>">
            <input type="hidden" name="category" value="<?= $category ?>">
            <input type="hidden" name="total_questions" value="<?= $total ?>">

            <?php foreach ($questions as $qi => $q): ?>
            <div class="chart-card mb-3 p-4" id="q<?= $qi ?>">
                <div class="d-flex justify-content-between mb-2">
                    <span class="badge bg-dark">Q<?= $qi+1 ?>/<?= $total ?></span>
                    <?php if (!empty($q['difficulty'])): ?>
                        <span class="badge bg-<?= ['Easy'=>'success','Medium'=>'warning','Hard'=>'danger'][$q['difficulty']]??'secondary' ?>"><?= $q['difficulty'] ?></span>
                    <?php endif; ?>
                </div>
                <p class="fw-semibold mb-3"><?= htmlspecialchars($q['question_text']) ?></p>
                <div class="d-flex flex-column gap-2">
                    <?php
                    $opts = is_array($q['options']) ? $q['options'] : json_decode($q['options']??'[]', true) ?: [];
                    foreach ($opts as $oi => $opt):
                        $letter = chr(65 + $oi);
                    ?>
                        <label class="d-flex gap-3 align-items-center p-3 rounded" style="background:var(--bg-elevated);border:1px solid rgba(255,255,255,0.07);cursor:pointer;transition:.15s" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='rgba(255,255,255,0.07)'">
                            <input type="radio" name="answers[<?= $q['question_id'] ?>]" value="<?= $letter ?>" style="accent-color:var(--primary)">
                            <span class="badge bg-primary me-2"><?= $letter ?></span>
                            <span class="small"><?= htmlspecialchars($opt) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success px-5" onclick="return confirm('Submit test? You cannot change answers after submitting.')">
                    <i class="bi bi-send-check me-2"></i>Submit Test
                </button>
                <a href="/placement/student/assessments" class="btn btn-outline-danger">Exit</a>
            </div>
        </form>
        <?php endif; ?>
    </div>
</div>
<script>
// Countdown timer
let mins = 30, secs = 0;
const tEl = document.getElementById('timer');
if (tEl) {
    const t = setInterval(() => {
        if (--secs < 0) { secs = 59; if (--mins < 0) { clearInterval(t); document.getElementById('testForm')?.submit(); return; } }
        tEl.textContent = String(mins).padStart(2,'0') + ':' + String(secs).padStart(2,'0');
        tEl.style.color = mins < 5 ? '#EF4444' : '#F59E0B';
    }, 1000);
}
</script>
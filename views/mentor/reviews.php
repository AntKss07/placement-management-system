<?php // views/mentor/reviews.php ?>
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-star me-2"></i>Reviews from Students</span></div>
            <div class="chart-body p-4">
                <div class="row g-3">
                <?php foreach ($reviews??[] as $r): ?>
                <div class="col-md-6">
                    <div class="p-3 rounded" style="background:var(--bg-elevated);border:1px solid rgba(255,255,255,0.07)">
                        <div class="d-flex justify-content-between mb-2">
                            <strong class="small"><?= htmlspecialchars($r['student_name']??'') ?></strong>
                            <span><?= str_repeat('⭐', (int)($r['rating']??0)) ?></span>
                        </div>
                        <p class="small text-muted mb-1"><?= htmlspecialchars($r['review_text']??'') ?></p>
                        <small class="text-muted"><?= date('d M Y', strtotime($r['created_at']??'now')) ?></small>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php if (empty($reviews)): ?><div class="col-12 text-center text-muted py-5"><i class="bi bi-star display-6 d-block mb-2 opacity-25"></i>No reviews yet.</div><?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- views/company/applications/view.php -->
<?php
$reqSkills = $reqSkills ?? [];
$studentSkills = $studentSkills ?? [];
$matched = array_intersect($reqSkills, $studentSkills);
$missing = array_diff($reqSkills, $studentSkills);
$matchPct = count($reqSkills) > 0 ? round(count($matched)/count($reqSkills)*100) : 0;
?>
<div class="row g-4">
    <!-- Header -->
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card p-4">
            <div class="d-flex gap-4 align-items-start flex-wrap">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:64px;height:64px;background:var(--primary);font-size:1.6rem;font-weight:700;flex-shrink:0">
                    <?= strtoupper(substr($app['student_name']??'?',0,1)) ?>
                </div>
                <div class="flex-grow-1">
                    <h4 class="fw-bold mb-1"><?= htmlspecialchars($app['student_name'] ?? '') ?></h4>
                    <div class="d-flex flex-wrap gap-3 text-muted small mb-2">
                        <span><i class="bi bi-mortarboard me-1"></i><?= $app['department'] ?? '' ?></span>
                        <span><i class="bi bi-envelope me-1"></i><?= htmlspecialchars($app['email'] ?? '') ?></span>
                        <?php if ($app['phone']): ?><span><i class="bi bi-phone me-1"></i><?= htmlspecialchars($app['phone']) ?></span><?php endif; ?>
                        <span><i class="bi bi-briefcase me-1"></i><?= htmlspecialchars($app['job_title'] ?? '') ?></span>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        <?php $sc=['Applied'=>'secondary','Under Review'=>'info','Shortlisted'=>'primary','Interview Scheduled'=>'warning','Selected'=>'success','Rejected'=>'danger'][$app['application_status']]??'secondary'; ?>
                        <span class="badge bg-<?=$sc?> fs-6"><?= $app['application_status'] ?></span>
                    </div>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <?php if (!empty($app['resume_path'])): ?>
                        <a href="/placement/<?= htmlspecialchars($app['resume_path']) ?>" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-file-pdf me-1"></i>Resume</a>
                    <?php endif; ?>
                    <a href="/placement/company/interviews/schedule?app_id=<?= $app['application_id'] ?>" class="btn btn-primary"><i class="bi bi-camera-video me-1"></i>Schedule Interview</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-5" data-aos="fade-up">
        <!-- Eligibility -->
        <div class="chart-card mb-4">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-shield-check me-2"></i>Eligibility Check</span></div>
            <div class="chart-body p-4">
                <?php if (!empty($eligibility)): ?>
                    <div class="alert <?= $eligibility['eligible']?'alert-success':'alert-danger' ?> border-0">
                        <strong><?= $eligibility['eligible'] ? '✅ Eligible' : '❌ Not Eligible' ?></strong>
                        <?php if (!empty($eligibility['reasons'])): ?>
                            <ul class="mb-0 mt-2 small"><?php foreach ($eligibility['reasons'] as $r): ?><li><?=$r?></li><?php endforeach; ?></ul>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <!-- Academic details -->
                <?php foreach ([['CGPA','cgpa'],['10th','tenth_percentage','%'],['12th','twelfth_percentage','%'],['Arrears','current_arrears'],['Arrear History','history_of_arrears']] as [$l,$k,$sfx='']): ?>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted"><?=$l?></span>
                        <span class="fw-bold"><?= htmlspecialchars($app[$k]??'-') ?><?=$sfx?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Skills match -->
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-lightning me-2"></i>Skills Match (<?= $matchPct ?>%)</span></div>
            <div class="chart-body p-4">
                <div class="progress mb-3" style="height:8px">
                    <div class="progress-bar bg-<?= $matchPct>=80?'success':($matchPct>=50?'warning':'danger') ?>" style="width:<?=$matchPct?>%"></div>
                </div>
                <?php foreach ($matched as $sk): ?><span class="badge bg-success me-1 mb-1"><?= htmlspecialchars($sk) ?></span><?php endforeach; ?>
                <?php foreach ($missing as $sk): ?><span class="badge bg-danger me-1 mb-1"><i class="bi bi-x me-1"></i><?= htmlspecialchars($sk) ?></span><?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="col-md-7" data-aos="fade-up">
        <!-- Update status -->
        <div class="chart-card mb-4">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-arrow-repeat me-2"></i>Update Status</span></div>
            <div class="chart-body p-4">
                <form method="POST" action="/placement/company/applications/update_status/<?= $app['application_id'] ?>">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?? '' ?>">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <select name="status" class="form-select">
                                <?php foreach (['Applied','Under Review','Shortlisted','Interview Scheduled','Selected','Rejected'] as $st): ?>
                                    <option <?= $app['application_status']===$st?'selected':'' ?>><?=$st?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <button class="btn btn-primary w-100"><i class="bi bi-save me-1"></i>Update</button>
                        </div>
                        <div class="col-12">
                            <textarea name="notes" class="form-control" rows="2" placeholder="Internal notes / reason for this status change..."></textarea>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Status history -->
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-clock-history me-2"></i>Status History</span></div>
            <div class="chart-body p-3">
                <?php foreach (array_slice($statusHistory??[], 0, 10) as $h): ?>
                    <div class="d-flex gap-2 align-items-center mb-2 small">
                        <span class="badge bg-secondary"><?= htmlspecialchars($h['old_status'] ?? 'New') ?></span>
                        <i class="bi bi-arrow-right text-muted"></i>
                        <span class="badge bg-primary"><?= htmlspecialchars($h['new_status']) ?></span>
                        <?php if ($h['comments']): ?><span class="text-muted">— <?= htmlspecialchars($h['comments']) ?></span><?php endif; ?>
                        <span class="text-muted ms-auto"><?= date('d M H:i', strtotime($h['changed_at'])) ?></span>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($statusHistory)): ?><p class="text-muted small py-2 text-center">No history yet.</p><?php endif; ?>
            </div>
        </div>
    </div>
</div>
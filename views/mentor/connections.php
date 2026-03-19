<?php // views/mentor/connections.php ?>
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-people me-2"></i>Student Connections</span></div>
            <div class="chart-body p-4">
                <div class="row g-3">
                <?php foreach ($connections??[] as $c):
                    $sc=['connected'=>'success','pending'=>'warning','disconnected'=>'secondary'][$c['connection_status']]??'secondary';
                ?><div class="col-md-4">
                    <div class="d-flex gap-3 align-items-center p-3 rounded" style="background:var(--bg-elevated);border:1px solid rgba(255,255,255,0.07)">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:44px;height:44px;background:var(--primary);font-size:1.1rem;font-weight:700;flex-shrink:0">
                            <?= strtoupper(substr($c['student_name']??'?',0,1)) ?>
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <div class="small fw-semibold text-truncate"><?= htmlspecialchars($c['student_name']??'') ?></div>
                            <div class="text-muted" style="font-size:.7rem"><?= $c['department']??'' ?> · CGPA <?= number_format($c['cgpa']??0,1) ?></div>
                            <span class="badge bg-<?=$sc?> mt-1"><?= ucfirst($c['connection_status']) ?></span>
                        </div>
                    </div>
                </div><?php endforeach; ?>
                <?php if (empty($connections)): ?><div class="col-12 text-center text-muted py-5"><i class="bi bi-people display-6 d-block mb-2 opacity-25"></i>No connections yet.</div><?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
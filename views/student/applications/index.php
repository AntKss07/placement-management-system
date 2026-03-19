<!-- views/student/applications/index.php -->
<div class="row g-4">
    <!-- Status summary -->
    <div class="col-12" data-aos="fade-up">
        <div class="row g-3">
            <?php
            $statCounts = [];
            foreach ($applications ?? [] as $a) $statCounts[$a['application_status']] = ($statCounts[$a['application_status']] ?? 0) + 1;
            $statCards = [
                'Applied'    => ['icon'=>'send','color'=>'#94A3B8'],
                'Shortlisted'=> ['icon'=>'check-circle','color'=>'#2563EB'],
                'Interview Scheduled'=>['icon'=>'camera-video','color'=>'#F59E0B'],
                'Selected'   => ['icon'=>'trophy','color'=>'#10B981'],
            ];
            foreach ($statCards as $label => $cfg): ?>
            <div class="col-6 col-md-3">
                <div class="kpi-card" style="--kpi-color:<?= $cfg['color'] ?>">
                    <div class="kpi-icon"><i class="bi bi-<?= $cfg['icon'] ?>-fill"></i></div>
                    <div class="kpi-value"><?= $statCounts[$label] ?? 0 ?></div>
                    <div class="kpi-label"><?= $label ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="col-12" data-aos="fade-up" data-aos-delay="100">
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-file-earmark-text me-2"></i>My Applications</span></div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Company</th><th>Job</th><th>Package</th><th>Applied On</th><th>Status</th><th>Timeline</th></tr></thead>
                    <tbody>
                    <?php foreach (($applications ?? []) as $app):
                        $sc = ['Applied'=>'secondary','Under Review'=>'info','Shortlisted'=>'primary','Interview Scheduled'=>'warning','Selected'=>'success','Rejected'=>'danger','Offer Received'=>'teal','Accepted'=>'success','Withdrawn'=>'dark'][$app['application_status']] ?? 'secondary';
                    ?>
                        <tr>
                            <td>
                                <strong class="small"><?= htmlspecialchars($app['company_name'] ?? '') ?></strong>
                                <?php if (!empty($app['company_city'])): ?>
                                    <small class="d-block text-muted"><?= htmlspecialchars($app['company_city']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td class="small"><?= htmlspecialchars($app['job_title'] ?? '') ?></td>
                            <td class="fw-bold small text-success"><?= htmlspecialchars($app['package_ctc'] ?? '-') ?></td>
                            <td><small class="text-muted"><?= date('d M Y', strtotime($app['applied_at'])) ?></small></td>
                            <td><span class="badge bg-<?= $sc ?>"><?= $app['application_status'] ?></span></td>
                            <td>
                                <!-- Mini timeline -->
                                <div class="d-flex gap-1 align-items-center">
                                    <?php foreach (['Applied','Shortlisted','Interview Scheduled','Selected'] as $step):
                                        $statuses = ['Applied','Under Review','Shortlisted','Interview Scheduled','Selected','Offer Received','Accepted'];
                                        $curIdx = array_search($app['application_status'], $statuses) ?: 0;
                                        $stepIdx = array_search($step, $statuses) ?: 99;
                                        $done = $curIdx >= $stepIdx;
                                    ?>
                                        <div class="rounded-circle" style="width:10px;height:10px;background:<?= $done?'var(--primary)':'rgba(148,163,184,0.2)' ?>"></div>
                                    <?php endforeach; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($applications)): ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-file-earmark-text display-6 d-block mb-2 opacity-25"></i>
                            You haven't applied to any jobs yet. <a href="/placement/student/jobs">Browse Jobs →</a>
                        </td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
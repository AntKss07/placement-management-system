<!-- views/company/dashboard.php -->
<div class="row g-4">

    <!-- ═══ KPI Cards ═══ -->
    <div class="col-12" data-aos="fade-down">
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="kpi-card" style="--kpi-color:#2563EB">
                    <div class="kpi-icon"><i class="bi bi-briefcase-fill"></i></div>
                    <div class="kpi-value" data-count="<?= $stats['open_jobs'] ?>"><?= $stats['open_jobs'] ?></div>
                    <div class="kpi-label">Open Jobs</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="kpi-card" style="--kpi-color:#F59E0B">
                    <div class="kpi-icon"><i class="bi bi-file-earmark-text-fill"></i></div>
                    <div class="kpi-value" data-count="<?= $stats['total_apps'] ?>"><?= $stats['total_apps'] ?></div>
                    <div class="kpi-label">Total Applications</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="kpi-card" style="--kpi-color:#10B981">
                    <div class="kpi-icon"><i class="bi bi-person-check-fill"></i></div>
                    <div class="kpi-value" data-count="<?= $stats['shortlisted'] ?>"><?= $stats['shortlisted'] ?></div>
                    <div class="kpi-label">Shortlisted</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="kpi-card" style="--kpi-color:#7C3AED">
                    <div class="kpi-icon"><i class="bi bi-trophy-fill"></i></div>
                    <div class="kpi-value" data-count="<?= $stats['placed'] ?>"><?= $stats['placed'] ?></div>
                    <div class="kpi-label">Students Placed</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ Application Status Chart + Active Jobs ═══ -->
    <div class="col-md-5" data-aos="fade-up" data-aos-delay="100">
        <div class="chart-card h-100">
            <div class="chart-header">
                <span class="chart-title"><i class="bi bi-pie-chart me-2"></i>Application Pipeline</span>
            </div>
            <div class="chart-body text-center" style="padding:1rem">
                <?php if (empty($statusData)): ?>
                    <p class="text-muted py-5 small">No applications yet. <a href="/placement/company/jobs/create">Post a job</a> to get started.</p>
                <?php else: ?>
                    <canvas id="statusChart" style="max-height:230px"></canvas>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-7" data-aos="fade-up" data-aos-delay="150">
        <div class="chart-card h-100">
            <div class="chart-header d-flex justify-content-between">
                <span class="chart-title"><i class="bi bi-briefcase me-2"></i>Active Job Postings</span>
                <a href="/placement/company/jobs/create" class="btn btn-sm btn-primary"><i class="bi bi-plus me-1"></i>Post Job</a>
            </div>
            <div class="chart-body p-0">
                <?php if (empty($activeJobs)): ?>
                    <div class="text-center py-5 text-muted small">
                        <i class="bi bi-briefcase display-6 d-block mb-2 opacity-25"></i>
                        No active jobs. <a href="/placement/company/jobs/create">Post your first job →</a>
                    </div>
                <?php else: ?>
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Title</th><th>Vacancies</th><th>Applied</th><th>Deadline</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($activeJobs as $job): ?>
                            <?php
                            $fillPct = $job['total_vacancies'] > 0
                                ? round(($job['filled_positions'] / $job['total_vacancies']) * 100)
                                : 0;
                            $daysLeft = (int)ceil((strtotime($job['application_deadline']) - time()) / 86400);
                            ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold small"><?= htmlspecialchars($job['job_title']) ?></div>
                                    <div class="text-muted" style="font-size:.72rem"><?= htmlspecialchars($job['package_ctc'] ?? '') ?> · <?= htmlspecialchars($job['job_type']) ?></div>
                                </td>
                                <td>
                                    <small><?= $job['remaining_vacancies'] ?>/<?= $job['total_vacancies'] ?></small>
                                    <div class="progress mt-1" style="height:4px">
                                        <div class="progress-bar bg-primary" style="width:<?= $fillPct ?>%"></div>
                                    </div>
                                </td>
                                <td><span class="badge bg-secondary"><?= $job['filled_positions'] ?></span></td>
                                <td>
                                    <span class="badge <?= $daysLeft <= 3 ? 'bg-danger' : ($daysLeft <= 7 ? 'bg-warning text-dark' : 'bg-success') ?>">
                                        <?= $daysLeft > 0 ? "{$daysLeft}d left" : 'Expired' ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="/placement/company/jobs/<?= $job['job_id'] ?>" class="btn btn-sm btn-outline-secondary">View</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ═══ Today's Interviews ═══ -->
    <?php if ($stats['scheduled_today'] > 0): ?>
    <div class="col-12" data-aos="fade-up" data-aos-delay="180">
        <div class="alert d-flex align-items-center gap-2 fw-semibold" style="background:rgba(245,158,11,0.12);border-color:rgba(245,158,11,0.4);border-radius:12px">
            <i class="bi bi-camera-video-fill fs-5 text-warning"></i>
            <span><?= $stats['scheduled_today'] ?> interview(s) scheduled for today. <a href="/placement/company/interviews" class="text-warning">View Interviews →</a></span>
        </div>
    </div>
    <?php endif; ?>

    <!-- ═══ Recent Applications ═══ -->
    <div class="col-12" data-aos="fade-up" data-aos-delay="200">
        <div class="chart-card">
            <div class="chart-header d-flex justify-content-between align-items-center">
                <span class="chart-title"><i class="bi bi-people me-2"></i>Recent Applications</span>
                <a href="/placement/company/applications" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr><th>Student</th><th>Department</th><th>CGPA</th><th>Job</th><th>Status</th><th>Applied</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentApps)): ?>
                            <tr><td colspan="7" class="text-center text-muted py-4">No applications yet.</td></tr>
                        <?php else: ?>
                        <?php foreach ($recentApps as $app):
                            $sc = ['Applied'=>'secondary','Under Review'=>'info','Shortlisted'=>'primary','Interview Scheduled'=>'warning','Selected'=>'success','Rejected'=>'danger'][$app['application_status']] ?? 'secondary';
                        ?>
                            <tr>
                                <td><strong class="small"><?= htmlspecialchars($app['student_name']) ?></strong></td>
                                <td><span class="badge bg-dark"><?= htmlspecialchars($app['department']) ?></span></td>
                                <td><?= number_format((float)$app['cgpa'], 2) ?></td>
                                <td class="small"><?= htmlspecialchars($app['job_title']) ?></td>
                                <td><span class="badge bg-<?= $sc ?>"><?= htmlspecialchars($app['application_status']) ?></span></td>
                                <td><small class="text-muted"><?= date('d M', strtotime($app['applied_at'])) ?></small></td>
                                <td>
                                    <a href="/placement/company/applications/<?= $app['application_id'] ?>" class="btn btn-sm btn-outline-secondary">Review</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script>
<?php if (!empty($statusData)): ?>
const sLabels = <?= json_encode(array_column($statusData, 'application_status')) ?>;
const sData   = <?= json_encode(array_column($statusData, 'cnt')) ?>;
const palette = ['#94A3B8','#06B6D4','#2563EB','#F59E0B','#10B981','#EF4444'];
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: { labels: sLabels, datasets: [{ data: sData, backgroundColor: palette, borderColor: '#1E293B', borderWidth: 2 }] },
    options: {
        cutout: '65%',
        plugins: {
            legend: { position: 'bottom', labels: { color: '#94A3B8', boxWidth: 12, padding: 8, font: { size: 11 } } }
        }
    }
});
<?php endif; ?>
</script>

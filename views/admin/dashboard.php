<!-- views/admin/dashboard.php -->
<div class="row g-4">

    <!-- ═══ KPI Cards ═══ -->
    <div class="col-12">
        <div class="kpi-grid" data-aos="fade-up">
            <div class="kpi-card" style="--kpi-color:#2563EB;--kpi-rgb:37,99,235">
                <div class="kpi-icon"><i class="bi bi-people-fill"></i></div>
                <div class="kpi-value" data-count="<?= $stats['total_students'] ?>"><?= number_format($stats['total_students']) ?></div>
                <div class="kpi-label">Active Students</div>
            </div>
            <div class="kpi-card" style="--kpi-color:#10B981;--kpi-rgb:16,185,129">
                <div class="kpi-icon"><i class="bi bi-building-check"></i></div>
                <div class="kpi-value" data-count="<?= $stats['total_companies'] ?>"><?= number_format($stats['total_companies']) ?></div>
                <div class="kpi-label">Active Companies</div>
            </div>
            <div class="kpi-card" style="--kpi-color:#F59E0B;--kpi-rgb:245,158,11">
                <div class="kpi-icon"><i class="bi bi-briefcase-fill"></i></div>
                <div class="kpi-value" data-count="<?= $stats['total_jobs'] ?>"><?= number_format($stats['total_jobs']) ?></div>
                <div class="kpi-label">Open Jobs</div>
            </div>
            <div class="kpi-card" style="--kpi-color:#7C3AED;--kpi-rgb:124,58,237">
                <div class="kpi-icon"><i class="bi bi-trophy-fill"></i></div>
                <div class="kpi-value" data-count="<?= $stats['total_placed'] ?>"><?= number_format($stats['total_placed']) ?></div>
                <div class="kpi-label">Students Placed</div>
            </div>
            <div class="kpi-card" style="--kpi-color:#06B6D4;--kpi-rgb:6,182,212">
                <div class="kpi-icon"><i class="bi bi-file-earmark-check"></i></div>
                <div class="kpi-value" data-count="<?= $stats['total_apps'] ?>"><?= number_format($stats['total_apps']) ?></div>
                <div class="kpi-label">Total Applications</div>
            </div>
            <div class="kpi-card" style="--kpi-color:#EF4444;--kpi-rgb:239,68,68">
                <div class="kpi-icon"><i class="bi bi-camera-video-fill"></i></div>
                <div class="kpi-value" data-count="<?= $stats['interviews_today'] ?>"><?= number_format($stats['interviews_today']) ?></div>
                <div class="kpi-label">Interviews Today</div>
            </div>
        </div>
    </div>

    <!-- ═══ Placement Rate Ring + This Month ═══ -->
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
        <div class="chart-card h-100">
            <div class="chart-header">
                <span class="chart-title"><i class="bi bi-circle-half me-2"></i>Placement Rate</span>
                <span class="badge bg-success"><?= $stats['placement_rate'] ?>%</span>
            </div>
            <div class="chart-body text-center">
                <div class="rate-ring">
                    <svg width="120" height="120" viewBox="0 0 120 120">
                        <circle cx="60" cy="60" r="45" fill="none" stroke="var(--bg-elevated)" stroke-width="12"/>
                        <circle id="rate-circle" cx="60" cy="60" r="45" fill="none" stroke="var(--success)" stroke-width="12"
                                stroke-dasharray="283" stroke-dashoffset="283" stroke-linecap="round"
                                style="transition: stroke-dashoffset 1.5s ease;"/>
                    </svg>
                    <div class="rate-text">
                        <span class="text-success fw-bold"><?= $stats['placement_rate'] ?>%</span>
                    </div>
                </div>
                <p class="text-muted mt-3 small">
                    <?= $stats['total_placed'] ?> placed of <?= $stats['total_students'] ?> students
                </p>
                <div class="d-flex justify-content-between px-3 mt-3">
                    <div class="text-center">
                        <div class="fw-bold text-warning fs-5"><?= $stats['this_month_placed'] ?></div>
                        <small class="text-muted">This Month</small>
                    </div>
                    <div class="text-center">
                        <div class="fw-bold text-info fs-5"><?= $stats['pending_apps'] ?></div>
                        <small class="text-muted">Pending Apps</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ Monthly Placements Chart ═══ -->
    <div class="col-md-8" data-aos="fade-up" data-aos-delay="150">
        <div class="chart-card h-100">
            <div class="chart-header">
                <span class="chart-title"><i class="bi bi-bar-chart-line me-2"></i>Monthly Placements (Last 6 Months)</span>
                <span class="live-dot"></span> <small class="text-muted">Live</small>
            </div>
            <div class="chart-body">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>
    </div>

    <!-- ═══ Department Breakdown ═══ -->
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
        <div class="chart-card h-100">
            <div class="chart-header">
                <span class="chart-title"><i class="bi bi-pie-chart me-2"></i>By Department</span>
            </div>
            <div class="chart-body">
                <canvas id="deptChart" style="max-height:220px"></canvas>
            </div>
        </div>
    </div>

    <!-- ═══ Recent Applications ═══ -->
    <div class="col-md-8" data-aos="fade-up" data-aos-delay="200">
        <div class="chart-card h-100">
            <div class="chart-header d-flex justify-content-between align-items-center">
                <span class="chart-title"><i class="bi bi-file-earmark-text me-2"></i>Recent Applications</span>
                <a href="/placement/admin/applications" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="chart-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Company</th>
                                <th>Job</th>
                                <th>Status</th>
                                <th>Applied</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (($recentApps ?? []) as $app): ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($app['student_name'] ?? '') ?></strong>
                                    <small class="d-block text-muted"><?= htmlspecialchars($app['department'] ?? '') ?></small>
                                </td>
                                <td><?= htmlspecialchars($app['company_name'] ?? '') ?></td>
                                <td><?= htmlspecialchars($app['job_title'] ?? '') ?></td>
                                <td>
                                    <?php
                                    $statusColors = [
                                        'Applied'              => 'secondary',
                                        'Under Review'         => 'info',
                                        'Shortlisted'          => 'primary',
                                        'Interview Scheduled'  => 'warning',
                                        'Selected'             => 'success',
                                        'Rejected'             => 'danger',
                                        'Offer Received'       => 'teal',
                                        'Accepted'             => 'success',
                                    ];
                                    $sColor = $statusColors[$app['application_status'] ?? ''] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?= $sColor ?>"><?= htmlspecialchars($app['application_status'] ?? '') ?></span>
                                </td>
                                <td><small class="text-muted"><?= date('d M', strtotime($app['applied_at'])) ?></small></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ Announcements ═══ -->
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="250">
        <div class="chart-card h-100">
            <div class="chart-header d-flex justify-content-between align-items-center">
                <span class="chart-title"><i class="bi bi-megaphone me-2"></i>Announcements</span>
                <a href="/placement/admin/announcements" class="btn btn-sm btn-outline-warning btn-sm">+ New</a>
            </div>
            <div class="chart-body p-3">
                <?php foreach (($recentAnnouncements ?? []) as $ann): ?>
                    <div class="announcement-card priority-<?= htmlspecialchars($ann['priority'] ?? 'normal') ?> mb-2">
                        <div class="fw-semibold small"><?= htmlspecialchars($ann['title']) ?></div>
                        <div class="text-muted" style="font-size:0.75rem"><?= date('d M Y', strtotime($ann['created_at'])) ?></div>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($recentAnnouncements)): ?>
                    <p class="text-muted small text-center py-2">No announcements yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<script>
// Placement rate ring animation
window.addEventListener('load', () => {
    const rate = <?= $stats['placement_rate'] ?>;
    const max  = 283;
    const offset = max - (rate / 100 * max);
    const circle = document.getElementById('rate-circle');
    if (circle) setTimeout(() => { circle.style.strokeDashoffset = offset; }, 300);
});

// Monthly Placement Chart
const mLabels = <?= json_encode(array_column($monthlyPlacements ?? [], 'month')) ?>;
const mData   = <?= json_encode(array_column($monthlyPlacements ?? [], 'cnt')) ?>;

new Chart(document.getElementById('monthlyChart'), {
    type: 'bar',
    data: {
        labels: mLabels,
        datasets: [{
            label: 'Placements',
            data: mData,
            backgroundColor: 'rgba(37,99,235,0.7)',
            borderColor: '#2563EB',
            borderWidth: 2,
            borderRadius: 8,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false }, tooltip: { callbacks: { label: ctx => ' Placed: ' + ctx.raw } } },
        scales: {
            y: { beginAtZero: true, ticks: { color: '#94A3B8' }, grid: { color: 'rgba(148,163,184,0.1)' } },
            x: { ticks: { color: '#94A3B8' }, grid: { display: false } }
        }
    }
});

// Dept Chart
const dLabels = <?= json_encode(array_column($deptStats ?? [], 'department')) ?>;
const dData   = <?= json_encode(array_column($deptStats ?? [], 'placed')) ?>;
const palette = ['#2563EB','#7C3AED','#10B981','#F59E0B','#EF4444','#06B6D4'];
new Chart(document.getElementById('deptChart'), {
    type: 'doughnut',
    data: {
        labels: dLabels,
        datasets: [{
            data: dData,
            backgroundColor: palette,
            borderWidth: 2,
            borderColor: '#1E293B',
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom', labels: { color: '#94A3B8', boxWidth: 12, padding: 10 } }
        }
    }
});

// SSE for live stats
const sse = new EventSource('/placement/sse/dashboard');
sse.addEventListener('stats', e => {
    const d = JSON.parse(e.data);
    // Update KPI badges live (optional extra touch)
});
sse.onerror = () => sse.close();
</script>

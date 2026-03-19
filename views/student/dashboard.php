<!-- views/student/dashboard.php -->
<div class="row g-4">

    <!-- ═══ Welcome Banner ═══ -->
    <div class="col-12" data-aos="fade-down">
        <?php if ($stats['is_placed']): ?>
            <div class="alert alert-success d-flex align-items-center gap-3 fs-6 fw-semibold" style="border-radius:12px;background:linear-gradient(135deg,rgba(16,185,129,0.15),rgba(16,185,129,0.05));border-color:rgba(16,185,129,0.4)">
                <i class="bi bi-patch-check-fill fs-2 text-success"></i>
                🎉 Congratulations! You are placed. Best of luck in your career!
            </div>
        <?php else: ?>
            <?php $profilePct = $stats['profile_pct'] ?? 0; ?>
            <div class="card" style="background:linear-gradient(135deg,#1E293B,#273548)">
                <div class="card-body d-flex align-items-center justify-content-between gap-3 flex-wrap">
                    <div>
                        <h4 class="mb-1 fw-bold">Welcome back, <?= htmlspecialchars(explode(' ',$_SESSION['user']['name'])[0]) ?>! 👋</h4>
                        <p class="text-muted mb-2 small">Level: <strong class="text-primary"><?= htmlspecialchars($stats['level_name']) ?></strong> · XP: <strong><?= number_format($stats['total_xp']) ?></strong></p>
                        <div class="xp-bar-wrapper">
                            <small class="text-muted">Profile</small>
                            <div class="xp-bar"><div class="xp-bar-fill" style="width:<?= $profilePct ?>%"></div></div>
                            <small class="text-muted"><?= $profilePct ?>%</small>
                        </div>
                    </div>
                    <?php if ($profilePct < 80): ?>
                        <a href="/placement/student/profile/edit" class="btn btn-primary">
                            <i class="bi bi-pencil-square me-2"></i>Complete Profile
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- ═══ KPI Stats ═══ -->
    <div class="col-12" data-aos="fade-up" data-aos-delay="100">
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="kpi-card text-center" style="--kpi-color:#2563EB">
                    <div class="kpi-icon mx-auto mb-1"><i class="bi bi-send-fill"></i></div>
                    <div class="kpi-value" data-count="<?= $stats['total_apps'] ?>"><?= $stats['total_apps'] ?></div>
                    <div class="kpi-label">Applications</div>
                    <a href="/placement/student/applications" class="stretched-link"></a>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="kpi-card text-center" style="--kpi-color:#F59E0B">
                    <div class="kpi-icon mx-auto mb-1"><i class="bi bi-camera-video-fill"></i></div>
                    <div class="kpi-value" data-count="<?= $stats['interviews'] ?>"><?= $stats['interviews'] ?></div>
                    <div class="kpi-label">Interviews</div>
                    <a href="/placement/student/interviews" class="stretched-link"></a>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="kpi-card text-center" style="--kpi-color:#10B981">
                    <div class="kpi-icon mx-auto mb-1"><i class="bi bi-bookmark-fill"></i></div>
                    <div class="kpi-value" data-count="<?= $stats['saved_jobs'] ?>"><?= $stats['saved_jobs'] ?></div>
                    <div class="kpi-label">Saved Jobs</div>
                    <a href="/placement/student/jobs/saved" class="stretched-link"></a>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="kpi-card text-center" style="--kpi-color:#7C3AED">
                    <div class="kpi-icon mx-auto mb-1"><i class="bi bi-clipboard-check-fill"></i></div>
                    <div class="kpi-value" data-count="<?= $stats['assessments'] ?>"><?= $stats['assessments'] ?></div>
                    <div class="kpi-label">Tests Taken</div>
                    <a href="/placement/student/assessments" class="stretched-link"></a>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ Upcoming Interviews ═══ -->
    <?php if (!empty($upcomingInterviews)): ?>
    <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="150">
        <div class="chart-card h-100">
            <div class="chart-header d-flex justify-content-between">
                <span class="chart-title"><i class="bi bi-camera-video me-2 text-warning"></i>Upcoming Interviews</span>
                <a href="/placement/student/interviews" class="btn btn-sm btn-outline-secondary">All</a>
            </div>
            <div class="chart-body p-3">
                <?php foreach ($upcomingInterviews as $iw): ?>
                    <div class="d-flex align-items-center gap-3 mb-3 p-2 rounded" style="background:var(--bg-elevated)">
                        <div class="text-center bg-warning" style="min-width:44px;height:44px;border-radius:10px;display:flex;flex-direction:column;align-items:center;justify-content:center;color:#333">
                            <span style="font-size:0.7rem;font-weight:700"><?= date('M', strtotime($iw['interview_date'])) ?></span>
                            <span style="font-size:1.1rem;font-weight:800;line-height:1"><?= date('d', strtotime($iw['interview_date'])) ?></span>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold small text-truncate"><?= htmlspecialchars($iw['company_name']) ?></div>
                            <div class="text-muted" style="font-size:0.75rem"><?= htmlspecialchars($iw['job_title']) ?></div>
                            <div class="text-muted" style="font-size:0.72rem">
                                <i class="bi bi-clock me-1"></i><?= date('h:i A', strtotime($iw['interview_time'])) ?>
                                <span class="badge bg-secondary ms-2" style="font-size:0.65rem"><?= htmlspecialchars($iw['interview_mode'] ?? 'Online') ?></span>
                            </div>
                        </div>
                        <?php if (!empty($iw['meeting_link'])): ?>
                            <a href="<?= htmlspecialchars($iw['meeting_link']) ?>" target="_blank" class="btn btn-sm btn-success">
                                <i class="bi bi-camera-video-fill"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- ═══ Recommended Jobs ═══ -->
    <div class="col-12 col-md-<?= !empty($upcomingInterviews) ? '6' : '8' ?>" data-aos="fade-up" data-aos-delay="200">
        <div class="chart-card h-100">
            <div class="chart-header d-flex justify-content-between">
                <span class="chart-title"><i class="bi bi-stars me-2 text-warning"></i>Recommended Jobs</span>
                <a href="/placement/student/jobs" class="btn btn-sm btn-outline-primary">Browse All</a>
            </div>
            <div class="chart-body p-3">
                <?php foreach (($recommendedJobs ?? []) as $job): ?>
                    <div class="d-flex align-items-center gap-3 mb-3" style="padding:10px;background:var(--bg-elevated);border-radius:10px">
                        <div class="flex-shrink-0">
                            <div style="width:40px;height:40px;border-radius:8px;background:var(--primary);display:flex;align-items:center;justify-content:center;font-size:1.1rem">
                                <i class="bi bi-briefcase text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold small text-truncate"><?= htmlspecialchars($job['job_title']) ?></div>
                            <div class="text-muted" style="font-size:0.75rem"><?= htmlspecialchars($job['company_name'] ?? '') ?> · <?= htmlspecialchars($job['package_ctc'] ?? '') ?></div>
                            <div style="font-size:0.7rem">
                                <span class="badge bg-success">Match <?= isset($job['score']) ? round($job['score']) : 80 ?>%</span>
                            </div>
                        </div>
                        <div class="flex-shrink-0 d-flex gap-1">
                            <a href="/placement/student/jobs/<?= $job['job_id'] ?>" class="btn btn-sm btn-outline-secondary">View</a>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($recommendedJobs)): ?>
                    <p class="text-muted text-center py-3 small"><i class="bi bi-search me-1"></i>Update your profile to get recommendations.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ═══ Recent Applications ═══ -->
    <div class="col-md-8" data-aos="fade-up" data-aos-delay="250">
        <div class="chart-card">
            <div class="chart-header d-flex justify-content-between">
                <span class="chart-title"><i class="bi bi-file-earmark-text me-2"></i>Recent Applications</span>
                <a href="/placement/student/applications" class="btn btn-sm btn-outline-secondary">All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Company</th><th>Role</th><th>Status</th><th>Date</th></tr></thead>
                    <tbody>
                        <?php foreach (($recentApps ?? []) as $app):
                            $statusColors = ['Applied'=>'secondary','Under Review'=>'info','Shortlisted'=>'primary','Interview Scheduled'=>'warning','Selected'=>'success','Rejected'=>'danger','Offer Received'=>'teal','Accepted'=>'success'];
                            $sc = $statusColors[$app['application_status']] ?? 'secondary';
                        ?>
                        <tr>
                            <td>
                                <?php if (!empty($app['company_logo'])): ?>
                                    <img src="/placement/<?= htmlspecialchars($app['company_logo']) ?>" height="22" class="rounded me-2" alt="">
                                <?php endif; ?>
                                <?= htmlspecialchars($app['company_name']) ?>
                            </td>
                            <td><?= htmlspecialchars($app['job_title']) ?></td>
                            <td><span class="badge bg-<?= $sc ?>"><?= htmlspecialchars($app['application_status']) ?></span></td>
                            <td><small class="text-muted"><?= date('d M', strtotime($app['applied_at'])) ?></small></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($recentApps)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">No applications yet. <a href="/placement/student/jobs">Browse Jobs →</a></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ═══ Badges & Announcements ═══ -->
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
        <!-- Badges -->
        <div class="chart-card mb-4">
            <div class="chart-header">
                <span class="chart-title"><i class="bi bi-award me-2 text-warning"></i>My Badges</span>
            </div>
            <div class="chart-body p-3">
                <?php if (!empty($badges)): ?>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach (array_slice($badges, 0, 6) as $badge): ?>
                            <span class="badge badge-tier-<?= htmlspecialchars($badge['tier'] ?? 'bronze') ?> fs-6 p-2" title="<?= htmlspecialchars($badge['description'] ?? $badge['badge_name'] ?? '') ?>">
                                <i class="<?= htmlspecialchars($badge['icon'] ?? 'bi bi-award') ?>"></i>
                                <?= htmlspecialchars($badge['badge_name'] ?? '') ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted small text-center py-2">Apply for jobs and take assessments to earn badges!</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Announcements -->
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-megaphone me-2"></i>Announcements</span></div>
            <div class="chart-body p-3">
                <?php foreach (($announcements ?? []) as $ann): ?>
                    <div class="announcement-card priority-<?= htmlspecialchars($ann['priority'] ?? 'normal') ?> mb-2">
                        <div class="fw-semibold small"><?= htmlspecialchars($ann['title']) ?></div>
                        <div class="text-muted" style="font-size:0.72rem"><?= date('d M', strtotime($ann['created_at'])) ?></div>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($announcements)): ?>
                    <p class="text-muted small text-center">No announcements.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

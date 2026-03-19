<!-- views/company/applications/index.php -->
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <!-- Filters -->
        <div class="chart-card mb-3 p-3">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small text-muted">Filter by Job</label>
                    <select name="job_id" class="form-select form-select-sm select2">
                        <option value="">All Jobs</option>
                        <?php foreach (($jobs ?? []) as $j): ?>
                            <option value="<?= $j['job_id'] ?>" <?= ($jobId??0)==$j['job_id']?'selected':'' ?>><?= htmlspecialchars($j['job_title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All</option>
                        <?php foreach ($statuses as $st): ?>
                            <option value="<?=$st?>" <?= ($status??'')===$st?'selected':'' ?>><?=$st?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-auto">
                    <button class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Filter</button>
                    <a href="/placement/company/applications" class="btn btn-outline-secondary btn-sm ms-1">Reset</a>
                </div>
            </form>
        </div>

        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-people me-2"></i>Applications (<?= count($applications ?? []) ?>)</span></div>
            <div class="table-responsive">
                <table class="table table-hover datatable mb-0">
                    <thead><tr><th>Student</th><th>Dept</th><th>CGPA</th><th>Job</th><th>Status</th><th>Applied</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach (($applications ?? []) as $app):
                        $sc = ['Applied'=>'secondary','Under Review'=>'info','Shortlisted'=>'primary','Interview Scheduled'=>'warning','Selected'=>'success','Rejected'=>'danger'][$app['application_status']] ?? 'secondary';
                    ?>
                        <tr>
                            <td>
                                <strong class="small"><?= htmlspecialchars($app['student_name']) ?></strong>
                                <small class="d-block text-muted"><?= htmlspecialchars($app['student_phone'] ?? '') ?></small>
                            </td>
                            <td><span class="badge bg-dark"><?= $app['department'] ?></span></td>
                            <td>
                                <span class="<?= $app['cgpa'] >= 8?'text-success':($app['cgpa']>=6.5?'text-warning':'text-danger') ?> fw-bold">
                                    <?= number_format($app['cgpa'], 2) ?>
                                </span>
                            </td>
                            <td class="small"><?= htmlspecialchars($app['job_title']) ?></td>
                            <td><span class="badge bg-<?= $sc ?>"><?= $app['application_status'] ?></span></td>
                            <td><small class="text-muted"><?= date('d M Y', strtotime($app['applied_at'])) ?></small></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="/placement/company/applications/view/<?= $app['application_id'] ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                                    <?php if (!empty($app['resume_path'])): ?>
                                        <a href="/placement/<?= htmlspecialchars($app['resume_path']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-file-pdf"></i></a>
                                    <?php endif; ?>
                                    <?php if ($app['application_status'] === 'Shortlisted'): ?>
                                        <a href="/placement/company/interviews/schedule?app_id=<?= $app['application_id'] ?>" class="btn btn-sm btn-success btn-sm"><i class="bi bi-camera-video me-1"></i>Schedule</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($applications)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-5">No applications found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
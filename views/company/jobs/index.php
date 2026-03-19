<!-- views/company/jobs/index.php -->
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card">
            <div class="chart-header d-flex justify-content-between">
                <span class="chart-title"><i class="bi bi-briefcase me-2"></i>My Job Postings</span>
                <a href="/placement/company/jobs/create" class="btn btn-primary btn-sm"><i class="bi bi-plus me-1"></i>Post New Job</a>
            </div>
            <!-- Status tabs -->
            <div class="px-3 pt-3">
                <div class="nav gap-2 mb-3">
                    <?php foreach (['' => 'All', 'open' => 'Open', 'closed' => 'Closed', 'expired' => 'Expired'] as $val => $label): ?>
                        <a href="?status=<?= $val ?>" class="btn btn-sm <?= ($status??'')===$val ? 'btn-primary' : 'btn-outline-secondary' ?>"><?= $label ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Job Title</th><th>Type</th><th>Package</th><th>Vacancies</th><th>Applications</th><th>Deadline</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach (($jobs ?? []) as $job):
                        $daysLeft = (int)ceil((strtotime($job['application_deadline']) - time()) / 86400);
                        $fillPct = $job['total_vacancies'] > 0 ? round($job['filled_positions']/$job['total_vacancies']*100) : 0;
                        $sc = ['open'=>'success','closed'=>'danger','expired'=>'secondary','draft'=>'warning'][$job['status']] ?? 'secondary';
                    ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($job['job_title']) ?></strong>
                                <?php if ($job['is_featured']): ?><span class="badge bg-warning text-dark ms-1 small">⭐</span><?php endif; ?>
                                <small class="text-muted d-block"><?= htmlspecialchars($job['location'] ?? '') ?></small>
                            </td>
                            <td><span class="badge bg-dark"><?= $job['job_type'] ?></span></td>
                            <td class="fw-bold text-success small"><?= htmlspecialchars($job['package_ctc'] ?? '-') ?></td>
                            <td style="min-width:110px">
                                <small><?= $job['remaining_vacancies'] ?> left / <?= $job['total_vacancies'] ?> total</small>
                                <div class="progress mt-1" style="height:4px">
                                    <div class="progress-bar bg-<?= $fillPct >= 100 ? 'danger' : 'primary' ?>" style="width:<?= $fillPct ?>%"></div>
                                </div>
                            </td>
                            <td class="text-center"><span class="badge bg-info"><?= (int)($job['app_count'] ?? 0) ?></span></td>
                            <td>
                                <span class="badge <?= $daysLeft<=3?'bg-danger':($daysLeft<=7?'bg-warning text-dark':'bg-secondary') ?>">
                                    <?= $daysLeft > 0 ? "{$daysLeft}d left" : 'Expired' ?>
                                </span>
                            </td>
                            <td><span class="badge bg-<?= $sc ?>"><?= ucfirst($job['status']) ?></span></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="/placement/company/jobs/edit/<?= $job['job_id'] ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                    <a href="/placement/company/applications?job_id=<?= $job['job_id'] ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-people"></i></a>
                                    <?php if ($job['status'] === 'open'): ?>
                                        <form method="POST" action="/placement/company/jobs/close/<?= $job['job_id'] ?>" class="d-inline">
                                            <input type="hidden" name="csrf_token" value="<?= $csrf ?? '' ?>">
                                            <button class="btn btn-sm btn-outline-danger" title="Close job"><i class="bi bi-x-circle"></i></button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($jobs)): ?>
                        <tr><td colspan="8" class="text-center text-muted py-5">
                            <i class="bi bi-briefcase display-6 d-block mb-2 opacity-25"></i>
                            No jobs posted yet. <a href="/placement/company/jobs/create">Post your first job →</a>
                        </td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
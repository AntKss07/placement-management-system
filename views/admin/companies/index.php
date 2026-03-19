<!-- views/admin/companies/index.php -->
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card">
            <div class="chart-header d-flex justify-content-between align-items-center">
                <span class="chart-title"><i class="bi bi-building me-2"></i>Companies</span>
                <a href="/placement/admin/companies/add" class="btn btn-primary btn-sm"><i class="bi bi-plus me-1"></i>Add Company</a>
            </div>
            <div class="p-3">
                <?php if (!empty($_SESSION['flash_success'])): ?>
                    <div class="alert alert-success alert-dismissible"><?= htmlspecialchars($_SESSION['flash_success']) ?> <button class="btn-close" data-bs-dismiss="alert"></button></div>
                    <?php unset($_SESSION['flash_success']); ?>
                <?php elseif (!empty($_SESSION['flash_error'])): ?>
                    <div class="alert alert-danger alert-dismissible"><?= htmlspecialchars($_SESSION['flash_error']) ?> <button class="btn-close" data-bs-dismiss="alert"></button></div>
                    <?php unset($_SESSION['flash_error']); ?>
                <?php endif; ?>
                <div class="table-responsive">
                    <table class="table table-hover datatable mb-0">
                        <thead><tr><th>#</th><th>Company</th><th>Industry</th><th>HR Contact</th><th>City</th><th>Status</th><th>Actions</th></tr></thead>
                        <tbody>
                        <?php foreach (($companies ?? []) as $i => $c): ?>
                            <tr>
                                <td><?= $i+1 ?></td>
                                <td>
                                    <?php if (!empty($c['logo'])): ?>
                                        <img src="/placement/<?= htmlspecialchars($c['logo']) ?>" height="28" class="rounded me-2" alt="">
                                    <?php endif; ?>
                                    <strong><?= htmlspecialchars($c['name']) ?></strong>
                                    <?php if ($c['founded_year']): ?><small class="text-muted d-block">Est. <?= $c['founded_year'] ?></small><?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($c['industry'] ?? '-') ?></td>
                                <td>
                                    <div><?= htmlspecialchars($c['hr_name'] ?? '') ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($c['hr_email']) ?></small>
                                </td>
                                <td><?= htmlspecialchars($c['city'] ?? '-') ?></td>
                                <td><span class="badge bg-<?= $c['status']==='active'?'success':'secondary' ?>"><?= ucfirst($c['status']) ?></span></td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="/placement/admin/companies/view/<?= $c['company_id'] ?>" class="btn btn-sm btn-outline-info" title="View"><i class="bi bi-eye"></i></a>
                                        <a href="/placement/admin/companies/edit/<?= $c['company_id'] ?>" class="btn btn-sm btn-outline-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <button class="btn btn-sm btn-outline-danger swal-confirm" data-action="/placement/admin/companies/delete/<?= $c['company_id'] ?>" data-csrf="<?= $csrf ?? '' ?>" title="Delete"><i class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
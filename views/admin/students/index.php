<!-- views/admin/students/index.php -->
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <!-- Filters -->
        <div class="chart-card mb-3 p-3">
            <form method="GET" class="row g-2 align-items-end" id="filter-form">
                <div class="col-md-3">
                    <label class="form-label small text-muted">Department</label>
                    <select name="dept" class="form-select form-select-sm select2">
                        <option value="">All Departments</option>
                        <?php foreach (['CSE','IT','ECE','EEE','MECH','CIVIL','AIDS','AIML'] as $d): ?>
                            <option value="<?= $d ?>" <?= ($_GET['dept']??'')===$d?'selected':'' ?>><?= $d ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All</option>
                        <option value="active" <?= ($_GET['status']??'')==='active'?'selected':'' ?>>Active</option>
                        <option value="placed" <?= ($_GET['status']??'')==='placed'?'selected':'' ?>>Placed</option>
                        <option value="inactive" <?= ($_GET['status']??'')==='inactive'?'selected':'' ?>>Inactive</option>
                    </select>
                </div>
                <div class="col-md-auto">
                    <button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-funnel me-1"></i>Filter</button>
                    <a href="/placement/admin/students" class="btn btn-outline-secondary btn-sm ms-1">Reset</a>
                </div>
                <div class="col-md-auto ms-auto">
                    <a href="/placement/admin/students/add" class="btn btn-success btn-sm"><i class="bi bi-person-plus me-1"></i>Add Student</a>
                </div>
            </form>
        </div>

        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-mortarboard me-2"></i>Students (<?= count($students ?? []) ?>)</span></div>
            <div class="table-responsive">
                <table class="table table-hover datatable mb-0">
                    <thead><tr><th>Roll No</th><th>Name</th><th>Dept</th><th>CGPA</th><th>10th</th><th>12th</th><th>Arrears</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach (($students ?? []) as $s): ?>
                        <tr>
                            <td><code><?= htmlspecialchars($s['roll_no']) ?></code></td>
                            <td>
                                <strong><?= htmlspecialchars($s['name']) ?></strong>
                                <small class="d-block text-muted"><?= htmlspecialchars($s['email']) ?></small>
                            </td>
                            <td><span class="badge bg-primary"><?= $s['department'] ?></span></td>
                            <td>
                                <span class="<?= $s['cgpa'] >= 8 ? 'text-success' : ($s['cgpa'] >= 6.5 ? 'text-warning' : 'text-danger') ?> fw-bold">
                                    <?= number_format($s['cgpa'], 2) ?>
                                </span>
                            </td>
                            <td><?= $s['tenth_percentage'] ?>%</td>
                            <td><?= $s['twelfth_percentage'] ?>%</td>
                            <td>
                                <?php if ($s['current_arrears'] > 0): ?>
                                    <span class="badge bg-danger"><?= $s['current_arrears'] ?> active</span>
                                <?php else: ?>
                                    <span class="text-success small">None</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php $sc = ['active'=>'success','placed'=>'primary','inactive'=>'secondary'][$s['status']] ?? 'secondary'; ?>
                                <span class="badge bg-<?= $sc ?>"><?= ucfirst($s['status']) ?></span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="/placement/admin/students/view/<?= $s['student_id'] ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                                    <a href="/placement/admin/students/edit/<?= $s['student_id'] ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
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
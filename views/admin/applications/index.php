<!-- views/admin/applications/index.php -->
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card">
            <div class="chart-header d-flex justify-content-between">
                <span class="chart-title"><i class="bi bi-file-earmark-text me-2"></i>All Applications</span>
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm" onchange="location='?status='+this.value" style="width:160px">
                        <option value="">All Status</option>
                        <?php foreach (['Applied','Under Review','Shortlisted','Interview Scheduled','Selected','Rejected','Offer Received','Accepted'] as $s): ?>
                            <option value="<?=$s?>" <?=($_GET['status']??'')===$s?'selected':''?>><?=$s?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover datatable mb-0">
                    <thead><tr><th>Student</th><th>Company</th><th>Job</th><th>Dept</th><th>CGPA</th><th>Status</th><th>Applied</th><th>View</th></tr></thead>
                    <tbody>
                    <?php foreach (($applications ?? []) as $app):
                        $sc = ['Applied'=>'secondary','Under Review'=>'info','Shortlisted'=>'primary','Interview Scheduled'=>'warning','Selected'=>'success','Rejected'=>'danger','Offer Received'=>'teal','Accepted'=>'success'][$app['application_status']] ?? 'secondary';
                    ?>
                        <tr>
                            <td><strong class="small"><?= htmlspecialchars($app['student_name'] ?? '') ?></strong></td>
                            <td class="small"><?= htmlspecialchars($app['company_name'] ?? '') ?></td>
                            <td class="small"><?= htmlspecialchars($app['job_title'] ?? '') ?></td>
                            <td><span class="badge bg-dark"><?= htmlspecialchars($app['department'] ?? '') ?></span></td>
                            <td><?= number_format((float)($app['cgpa'] ?? 0), 2) ?></td>
                            <td><span class="badge bg-<?= $sc ?>"><?= htmlspecialchars($app['application_status']) ?></span></td>
                            <td><small class="text-muted"><?= date('d M Y', strtotime($app['applied_at'])) ?></small></td>
                            <td><a href="/placement/admin/applications/view/<?= $app['application_id'] ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php // views/officer/drives.php ?>
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card">
            <div class="chart-header d-flex justify-content-between align-items-center">
                <span class="chart-title"><i class="bi bi-calendar-event me-2"></i>Placement Drives</span>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#driveModal"><i class="bi bi-plus me-1"></i>Schedule Drive</button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover datatable mb-0">
                    <thead><tr><th>Company</th><th>Date</th><th>Jobs</th><th>Registered</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach ($drives??[] as $d):
                        $sc=['upcoming'=>'info','ongoing'=>'warning','completed'=>'success','cancelled'=>'secondary'][$d['status']]??'secondary';
                    ?>
                    <tr>
                        <td class="fw-semibold small"><?= htmlspecialchars($d['company_name']??$d['title']??'') ?></td>
                        <td><small><?= date('d M Y', strtotime($d['drive_date']??'now')) ?></small></td>
                        <td class="text-center"><?= $d['job_count']??'-' ?></td>
                        <td class="text-center"><?= $d['registered_count']??'-' ?></td>
                        <td><span class="badge bg-<?=$sc?>"><?= ucfirst($d['status']) ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($drives)): ?><tr><td colspan="5" class="text-center text-muted py-5">No drives scheduled yet.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
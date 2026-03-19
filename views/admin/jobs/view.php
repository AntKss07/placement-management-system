<!-- views/admin/jobs/view.php -->
<?php $skills = json_decode($job['required_skills']??'[]', true) ?: []; ?>
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card p-4">
            <div class="d-flex justify-content-between flex-wrap gap-2">
                <div>
                    <h4 class="fw-bold"><?= htmlspecialchars($job['job_title']) ?></h4>
                    <div class="text-muted small d-flex gap-3 flex-wrap">
                        <span><i class="bi bi-building me-1"></i><?= htmlspecialchars($job['company_name']??'') ?></span>
                        <span><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($job['location']??'') ?></span>
                        <span><i class="bi bi-currency-rupee me-1"></i><?= htmlspecialchars($job['package_ctc']??'') ?></span>
                    </div>
                </div>
                <div>
                    <?php $sc=['open'=>'success','closed'=>'danger','expired'=>'secondary','draft'=>'warning'][$job['status']]??'secondary'; ?>
                    <span class="badge bg-<?=$sc?> fs-6"><?= ucfirst($job['status']) ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-7" data-aos="fade-up">
        <div class="chart-card mb-4">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-file-text me-2"></i>Description</span></div>
            <div class="chart-body p-4 small" style="line-height:1.8;white-space:pre-wrap"><?= htmlspecialchars($job['job_description']) ?></div>
        </div>
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-people me-2"></i>Applications (<?= count($applications??[]) ?>)</span></div>
            <div class="table-responsive" style="max-height:260px;overflow-y:auto">
                <table class="table table-sm table-hover mb-0">
                    <thead><tr><th>Student</th><th>CGPA</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach ($applications??[] as $app):
                        $sc=['Applied'=>'secondary','Shortlisted'=>'primary','Selected'=>'success','Rejected'=>'danger'][$app['application_status']]??'secondary';
                    ?><tr>
                        <td class="small"><?= htmlspecialchars($app['student_name']??'') ?></td>
                        <td class="fw-bold small"><?= number_format($app['cgpa']??0,2) ?></td>
                        <td><span class="badge bg-<?=$sc?>"><?=$app['application_status']?></span></td>
                    </tr><?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-5" data-aos="fade-up">
        <div class="chart-card mb-4">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-info-circle me-2"></i>Job Details</span></div>
            <div class="chart-body p-4">
                <?php foreach ([['Type',$job['job_type']],['Package',$job['package_ctc']??''],['Vacancies',$job['total_vacancies'].' total · '.$job['remaining_vacancies'].' left'],['Deadline',date('d M Y',strtotime($job['application_deadline']))],['Posted',date('d M Y',strtotime($job['created_at']))]] as [$l,$v]): ?>
                    <div class="d-flex justify-content-between mb-2 small"><span class="text-muted"><?=$l?></span><span class="fw-semibold"><?= htmlspecialchars($v) ?></span></div>
                <?php endforeach; ?>
                <hr class="opacity-10">
                <div class="fw-semibold small mb-2">Required Skills</div>
                <?php foreach ($skills as $sk): ?><span class="badge bg-dark me-1 mb-1"><?= htmlspecialchars($sk) ?></span><?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
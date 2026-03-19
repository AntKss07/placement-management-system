<?php // views/company/jobs/view.php ?>
<?php $skills = json_decode($job['required_skills']??'[]', true) ?: []; ?>
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card p-4 d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <h4 class="fw-bold mb-1"><?= htmlspecialchars($job['job_title']) ?></h4>
                <?php $sc=['open'=>'success','closed'=>'danger','draft'=>'warning','expired'=>'secondary'][$job['status']]??'secondary'; ?>
                <span class="badge bg-<?=$sc?> me-2"><?= ucfirst($job['status']) ?></span>
                <?php if ($job['is_featured']??0): ?><span class="badge bg-warning text-dark">⭐ Featured</span><?php endif; ?>
            </div>
            <div class="d-flex gap-2">
                <a href="/placement/company/jobs/edit/<?= $job['job_id'] ?>" class="btn btn-primary"><i class="bi bi-pencil me-1"></i>Edit</a>
                <?php if ($job['status']==='open'): ?>
                    <form method="POST" action="/placement/company/jobs/close/<?=$job['job_id']?>">
                        <input type="hidden" name="csrf_token" value="<?=$csrf??''?>">
                        <button class="btn btn-danger" onclick="return confirm('Close this job?')"><i class="bi bi-x-circle me-1"></i>Close</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-7" data-aos="fade-up">
        <div class="chart-card mb-4">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-file-text me-2"></i>Description</span></div>
            <div class="chart-body p-4 small" style="line-height:1.8;white-space:pre-wrap"><?= htmlspecialchars($job['job_description']) ?></div>
        </div>
        <!-- Applications list for this job -->
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-people me-2"></i>Applications (<?= count($applications??[]) ?>)</span></div>
            <div class="table-responsive" style="max-height:300px;overflow-y:auto">
                <table class="table table-sm table-hover mb-0">
                    <thead><tr><th>Student</th><th>Dept</th><th>CGPA</th><th>Status</th><th>Action</th></tr></thead>
                    <tbody>
                    <?php foreach ($applications??[] as $app):
                        $sc=['Applied'=>'secondary','Shortlisted'=>'primary','Selected'=>'success','Rejected'=>'danger','Interview Scheduled'=>'warning'][$app['application_status']]??'secondary';
                    ?><tr>
                        <td class="small"><?= htmlspecialchars($app['student_name']) ?></td>
                        <td><span class="badge bg-dark"><?=$app['department']?></span></td>
                        <td class="fw-bold small"><?= number_format($app['cgpa'],2) ?></td>
                        <td><span class="badge bg-<?=$sc?>"><?=$app['application_status']?></span></td>
                        <td><a href="/placement/company/applications/view/<?=$app['application_id']?>" class="btn btn-xs btn-outline-primary small">View</a></td>
                    </tr><?php endforeach; ?>
                    <?php if (empty($applications)): ?><tr><td colspan="5" class="text-center text-muted py-3 small">No applications yet.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-5" data-aos="fade-up">
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-info-circle me-2"></i>Job Details</span></div>
            <div class="chart-body p-4">
                <?php foreach ([['Type',$job['job_type']],['Location',$job['location']??''],['Package',$job['package_ctc']??''],['Deadline',date('d M Y',strtotime($job['application_deadline']))],['Total Vacancies',$job['total_vacancies']],['Filled',$job['filled_vacancies']??0],['Remaining',$job['remaining_vacancies']??$job['total_vacancies']],['Posted On',date('d M Y', strtotime($job['created_at']))]] as [$l,$v]): ?>
                    <div class="d-flex justify-content-between mb-2 small"><span class="text-muted"><?=$l?></span><span class="fw-semibold"><?= htmlspecialchars($v) ?></span></div>
                <?php endforeach; ?>
                <!-- Vacancy progress -->
                <?php $pct = $job['total_vacancies'] > 0 ? round(($job['filled_vacancies']??0)/$job['total_vacancies']*100) : 0; ?>
                <div class="progress mt-2" style="height:8px"><div class="progress-bar bg-success" style="width:<?=$pct?>%"></div></div>
                <div class="text-muted small mt-1"><?=$pct?>% filled</div>
                <hr class="opacity-10">
                <div class="small fw-semibold mb-2">Required Skills</div>
                <?php foreach ($skills as $sk): ?><span class="badge bg-dark me-1 mb-1"><?= htmlspecialchars($sk) ?></span><?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php // views/student/jobs/saved.php ?>
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-bookmark-fill me-2"></i>Saved Jobs (<?= count($savedJobs??[]) ?>)</span></div>
            <div class="chart-body">
            <?php if (empty($savedJobs)): ?>
                <div class="text-center py-5 text-muted"><i class="bi bi-bookmark display-6 d-block mb-2 opacity-25"></i><small>No saved jobs yet. Bookmark jobs you're interested in!</small><br><a href="/placement/student/jobs" class="btn btn-primary mt-3">Browse Jobs</a></div>
            <?php endif; ?>
            <div class="row g-3 p-3">
            <?php foreach ($savedJobs??[] as $job):
                $skills = json_decode($job['required_skills']??'[]', true) ?: [];
                $daysLeft = (int)ceil((strtotime($job['application_deadline']) - time()) / 86400);
                $applied = in_array($job['job_id'], $appliedJobIds??[]);
            ?><div class="col-md-6">
                <div class="chart-card h-100 p-3">
                    <div class="d-flex justify-content-between mb-2">
                        <div>
                            <h6 class="fw-bold mb-0"><?= htmlspecialchars($job['job_title']) ?></h6>
                            <small class="text-muted"><?= htmlspecialchars($job['company_name']??'') ?></small>
                        </div>
                        <form method="POST" action="/placement/student/jobs/save/<?=$job['job_id']?>">
                            <input type="hidden" name="csrf_token" value="<?=$csrf??''?>">
                            <button class="btn btn-sm btn-warning" title="Unsave"><i class="bi bi-bookmark-fill"></i></button>
                        </form>
                    </div>
                    <div class="d-flex gap-2 flex-wrap mb-2">
                        <span class="badge bg-dark"><?=$job['job_type']?></span>
                        <span class="badge bg-success"><?= htmlspecialchars($job['package_ctc']??'') ?></span>
                        <span class="badge <?=$daysLeft<=3?'bg-danger':($daysLeft<=7?'bg-warning text-dark':'bg-secondary')?>"><?=$daysLeft>0?$daysLeft.'d left':'Closed'?></span>
                    </div>
                    <?php if ($applied): ?>
                        <span class="btn btn-sm btn-success disabled w-100"><i class="bi bi-check2 me-1"></i>Applied</span>
                    <?php elseif ($daysLeft > 0): ?>
                        <a href="/placement/student/jobs/view/<?=$job['job_id']?>" class="btn btn-sm btn-primary w-100">Apply Now</a>
                    <?php else: ?>
                        <span class="btn btn-sm btn-secondary disabled w-100">Closed</span>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
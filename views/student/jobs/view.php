<!-- views/student/jobs/view.php -->
<?php $skills = json_decode($job['required_skills'] ?? '[]', true) ?: [];
      $daysLeft = (int)ceil((strtotime($job['application_deadline']) - time()) / 86400);
?>
<div class="row g-4">
    <!-- Job header -->
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card p-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <div class="d-flex gap-2 flex-wrap mb-2">
                        <span class="badge bg-dark"><?= htmlspecialchars($job['job_type']) ?></span>
                        <?php if ($job['is_featured']): ?><span class="badge bg-warning text-dark">⭐ Featured</span><?php endif; ?>
                        <span class="badge bg-<?= $job['status']==='open'?'success':'secondary' ?>"><?= ucfirst($job['status']) ?></span>
                    </div>
                    <h3 class="fw-bold mb-1"><?= htmlspecialchars($job['job_title']) ?></h3>
                    <div class="d-flex gap-3 text-muted small flex-wrap">
                        <span><i class="bi bi-building me-1"></i><?= htmlspecialchars($job['company_name'] ?? '') ?></span>
                        <?php if ($job['location']): ?><span><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($job['location']) ?></span><?php endif; ?>
                        <span><i class="bi bi-currency-rupee me-1"></i><?= htmlspecialchars($job['package_ctc'] ?? '') ?></span>
                        <span><i class="bi bi-people me-1"></i><?= $job['remaining_vacancies'] ?> vacancies</span>
                    </div>
                </div>
                <div class="text-end">
                    <div class="badge fs-6 mb-2 <?= $daysLeft<=3?'bg-danger':($daysLeft<=7?'bg-warning text-dark':'bg-success') ?>">
                        <?= $daysLeft > 0 ? "{$daysLeft} days left" : 'Closed' ?>
                    </div><br>
                    <?php if ($applied ?? false): ?>
                        <span class="btn btn-success disabled"><i class="bi bi-check2-circle me-2"></i>Already Applied</span>
                    <?php elseif ($daysLeft > 0 && ($eligible['eligible'] ?? true)): ?>
                        <form method="POST" action="/placement/student/jobs/apply/<?= $job['job_id'] ?>" class="d-inline">
                            <input type="hidden" name="csrf_token" value="<?= $csrf ?? '' ?>">
                            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-send me-2"></i>Apply Now</button>
                        </form>
                    <?php elseif (!($eligible['eligible'] ?? true)): ?>
                        <button class="btn btn-danger disabled"><i class="bi bi-x-circle me-2"></i>Not Eligible</button>
                    <?php else: ?>
                        <button class="btn btn-secondary disabled">Closed</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Eligibility check -->
    <?php if (!empty($eligible)): ?>
    <div class="col-12" data-aos="fade-up">
        <div class="alert <?= $eligible['eligible'] ? 'alert-success' : 'alert-danger' ?> border-0 rounded-3">
            <strong><i class="bi bi-<?= $eligible['eligible']?'check-circle':'x-circle' ?> me-2"></i><?= $eligible['eligible'] ? 'You are eligible for this position!' : 'You do not meet the eligibility criteria.' ?></strong>
            <?php if (!empty($eligible['reasons'])): ?>
            <ul class="mb-0 mt-2">
                <?php foreach ($eligible['reasons'] as $reason): ?>
                    <li class="small"><?= htmlspecialchars($reason) ?></li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="col-md-8" data-aos="fade-up">
        <!-- Description -->
        <div class="chart-card mb-4">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-file-text me-2"></i>Job Description</span></div>
            <div class="chart-body p-4">
                <div class="small" style="line-height:1.8;white-space:pre-wrap"><?= htmlspecialchars($job['job_description']) ?></div>
            </div>
        </div>
        <!-- Required skills -->
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-lightning me-2"></i>Required Skills</span></div>
            <div class="chart-body p-4">
                <?php foreach ($skills as $sk):
                    $own = in_array($sk, $studentSkills ?? []);
                ?>
                    <span class="badge me-2 mb-2 p-2" style="background:<?= $own?'rgba(16,185,129,0.2)':'rgba(239,68,68,0.15)' ?>;color:<?= $own?'#10B981':'#EF4444' ?>;border:1px solid <?= $own?'#10B98140':'#EF446640' ?>">
                        <i class="bi bi-<?= $own?'check2':'x' ?> me-1"></i><?= htmlspecialchars($sk) ?>
                    </span>
                <?php endforeach; ?>
                <?php if (empty($skills)): ?><p class="text-muted small">No specific skills requirement listed.</p><?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
        <!-- Job Details -->
        <div class="chart-card mb-4">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-info-circle me-2"></i>Job Details</span></div>
            <div class="chart-body p-4">
                <?php foreach ([
                    ['Company',     $job['company_name']??'',         'building'],
                    ['Job Type',    $job['job_type'],                  'briefcase'],
                    ['Location',    $job['location']??'',              'geo-alt'],
                    ['Package',     $job['package_ctc']??'',           'currency-rupee'],
                    ['Deadline',    date('d M Y', strtotime($job['application_deadline'])), 'calendar'],
                    ['Vacancies',   $job['remaining_vacancies'].' left', 'people'],
                ] as [$l,$v,$ic]): ?>
                    <div class="d-flex gap-2 align-items-start mb-2">
                        <i class="bi bi-<?=$ic?> text-muted mt-1 small" style="min-width:16px"></i>
                        <div><div class="text-muted" style="font-size:.7rem"><?=$l?></div><div class="small fw-semibold"><?= htmlspecialchars($v) ?></div></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <!-- Min Criteria -->
        <?php if (!empty($eligibility)): ?>
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-check-circle me-2"></i>Eligibility Criteria</span></div>
            <div class="chart-body p-4">
                <?php foreach ([['Min CGPA',$eligibility['min_cgpa']??''],['Max Arrears',$eligibility['max_arrears']??''],['Allowed Depts',implode(', ', json_decode($eligibility['allowed_departments']??'[]',true)?:[])]] as [$l,$v]): ?>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted"><?=$l?></span><span class="fw-semibold"><?= htmlspecialchars($v) ?: 'Any' ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
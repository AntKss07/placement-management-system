<?php // views/student/companies/view.php  ?>
<?php $c = $company ?? []; ?>
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card p-4">
            <div class="d-flex gap-4 align-items-center flex-wrap">
                <?php if (!empty($c['logo'])): ?>
                    <img src="/placement/<?= htmlspecialchars($c['logo']) ?>" height="60" class="rounded" alt="">
                <?php else: ?>
                    <div class="rounded d-flex align-items-center justify-content-center" style="width:60px;height:60px;background:var(--primary);font-size:1.5rem;font-weight:700"><?= strtoupper(substr($c['name']??'?',0,1)) ?></div>
                <?php endif; ?>
                <div class="flex-grow-1">
                    <h4 class="fw-bold mb-1"><?= htmlspecialchars($c['name']??'') ?></h4>
                    <div class="d-flex flex-wrap gap-3 text-muted small">
                        <span><i class="bi bi-building me-1"></i><?= htmlspecialchars($c['industry']??'') ?></span>
                        <?php if ($c['city']): ?><span><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($c['city']) ?></span><?php endif; ?>
                        <?php if ($c['founded_year']): ?><span>Est. <?= $c['founded_year'] ?></span><?php endif; ?>
                        <?php if ($c['employee_count']): ?><span><i class="bi bi-people me-1"></i><?= htmlspecialchars($c['employee_count']) ?></span><?php endif; ?>
                    </div>
                    <div class="mt-2 d-flex gap-2">
                        <?php if ($c['website']??''): ?><a href="<?= htmlspecialchars($c['website']) ?>" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-globe me-1"></i>Website</a><?php endif; ?>
                        <?php if ($c['linkedin_url']??''): ?><a href="<?= htmlspecialchars($c['linkedin_url']) ?>" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-linkedin me-1"></i>LinkedIn</a><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-5" data-aos="fade-up">
        <div class="chart-card h-100">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-info-circle me-2"></i>About</span></div>
            <div class="chart-body p-4">
                <p class="small text-muted" style="line-height:1.8"><?= htmlspecialchars($c['description']??'No description available.') ?></p>
                <hr class="opacity-10">
                <?php foreach ([['Min CGPA',$c['eligibility_min_cgpa']??''],['Max Arrears',$c['eligibility_max_arrears']??''],['Allowed Depts',implode(', ',json_decode($c['allowed_departments']??'[]',true)?:[])]] as [$l,$v]): ?>
                    <div class="d-flex justify-content-between mb-2 small"><span class="text-muted"><?=$l?></span><span class="fw-semibold"><?= htmlspecialchars($v)?:'-' ?></span></div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="col-md-7" data-aos="fade-up">
        <div class="chart-card h-100">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-briefcase me-2"></i>Open Jobs</span></div>
            <div class="chart-body p-3">
                <div class="row g-2">
                <?php foreach ($openJobs??[] as $job):
                    $daysLeft = (int)ceil((strtotime($job['application_deadline'])-time())/86400);
                    $applied = in_array($job['job_id'], $appliedJobIds??[]);
                ?><div class="col-12">
                    <div class="d-flex justify-content-between align-items-center p-2 rounded" style="background:var(--bg-elevated);border:1px solid rgba(255,255,255,0.07)">
                        <div>
                            <div class="small fw-semibold"><?= htmlspecialchars($job['job_title']) ?></div>
                            <div class="d-flex gap-2 flex-wrap mt-1">
                                <span class="badge bg-dark"><?= $job['job_type'] ?></span>
                                <span class="badge bg-success"><?= htmlspecialchars($job['package_ctc']??'') ?></span>
                            </div>
                        </div>
                        <div class="d-flex gap-2 align-items-center">
                            <span class="badge <?=$daysLeft<=3?'bg-danger':($daysLeft<=7?'bg-warning text-dark':'bg-secondary')?>"><?=$daysLeft>0?$daysLeft.'d':'Closed'?></span>
                            <?php if ($applied): ?>
                                <span class="btn btn-sm btn-success disabled">Applied</span>
                            <?php elseif ($daysLeft > 0): ?>
                                <a href="/placement/student/jobs/view/<?=$job['job_id']?>" class="btn btn-sm btn-primary">Apply</a>
                            <?php else: ?>
                                <span class="btn btn-sm btn-secondary disabled">Closed</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div><?php endforeach; ?>
                <?php if (empty($openJobs)): ?><div class="col-12 text-center text-muted py-4 small">No open positions currently.</div><?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
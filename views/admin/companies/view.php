<!-- views/admin/companies/view.php -->
<?php $c = $company ?? []; ?>
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card p-4">
            <div class="d-flex gap-4 align-items-center flex-wrap">
                <?php if (!empty($c['logo'])): ?>
                    <img src="/placement/<?= htmlspecialchars($c['logo']) ?>" height="60" class="rounded" alt="">
                <?php else: ?>
                    <div class="rounded d-flex align-items-center justify-content-center" style="width:60px;height:60px;background:var(--primary);font-size:1.5rem;font-weight:700">
                        <?= strtoupper(substr($c['name']??'?',0,1)) ?>
                    </div>
                <?php endif; ?>
                <div class="flex-grow-1">
                    <h4 class="fw-bold mb-1"><?= htmlspecialchars($c['name']??'') ?></h4>
                    <div class="d-flex flex-wrap gap-3 text-muted small">
                        <span><i class="bi bi-building me-1"></i><?= htmlspecialchars($c['industry']??'') ?></span>
                        <?php if ($c['city']): ?><span><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($c['city']) ?></span><?php endif; ?>
                        <?php if ($c['website']??''): ?><a href="<?= htmlspecialchars($c['website']) ?>" target="_blank" class="text-primary small"><i class="bi bi-globe me-1"></i>Website</a><?php endif; ?>
                    </div>
                    <span class="badge bg-<?= $c['status']==='active'?'success':'secondary' ?> mt-2"><?= ucfirst($c['status']??'active') ?></span>
                </div>
                <a href="/placement/admin/companies/edit/<?= $c['company_id']??'' ?>" class="btn btn-primary"><i class="bi bi-pencil me-2"></i>Edit</a>
            </div>
        </div>
    </div>

    <div class="col-md-5" data-aos="fade-up">
        <div class="chart-card h-100">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-info-circle me-2"></i>Company Details</span></div>
            <div class="chart-body p-4">
                <?php foreach ([['HR Name',$c['hr_name']??''],['HR Email',$c['hr_email']??''],['HR Phone',$c['hr_phone']??''],['City',$c['city']??''],['State',$c['state']??''],['Founded',$c['founded_year']??''],['Employees',$c['employee_count']??'']] as [$l,$v]): ?>
                    <?php if ($v): ?><div class="d-flex justify-content-between mb-2 small"><span class="text-muted"><?=$l?></span><span class="fw-semibold"><?= htmlspecialchars($v) ?></span></div><?php endif; ?>
                <?php endforeach; ?>
                <?php if ($c['description']): ?>
                    <hr class="opacity-10"><p class="small text-muted"><?= htmlspecialchars($c['description']) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-7" data-aos="fade-up">
        <div class="chart-card h-100">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-briefcase me-2"></i>Job Postings (<?= count($jobs??[]) ?>)</span></div>
            <div class="table-responsive" style="max-height:320px;overflow-y:auto">
                <table class="table table-sm table-hover mb-0">
                    <thead><tr><th>Title</th><th>Status</th><th>Apps</th><th>Deadline</th></tr></thead>
                    <tbody>
                    <?php foreach ($jobs??[] as $j):
                        $sc=['open'=>'success','closed'=>'danger','expired'=>'secondary'][$j['status']]??'secondary';
                    ?>
                    <tr>
                        <td class="small"><?= htmlspecialchars($j['job_title']) ?></td>
                        <td><span class="badge bg-<?=$sc?>"><?=$j['status']?></span></td>
                        <td class="text-center"><?= $j['app_count']??0 ?></td>
                        <td><small class="text-muted"><?= date('d M Y', strtotime($j['application_deadline'])) ?></small></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($jobs)): ?><tr><td colspan="4" class="text-center text-muted py-3 small">No jobs posted.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
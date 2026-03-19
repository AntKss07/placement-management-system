<!-- views/admin/students/view.php -->
<?php $s = $student ?? []; ?>
<div class="row g-4">
    <!-- Header card -->
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card p-4">
            <div class="d-flex gap-4 align-items-center flex-wrap">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:72px;height:72px;background:var(--primary);font-size:1.8rem;font-weight:700">
                    <?= strtoupper(substr($s['name']??'?',0,1)) ?>
                </div>
                <div class="flex-grow-1">
                    <h4 class="fw-bold mb-1"><?= htmlspecialchars($s['name']??'') ?></h4>
                    <div class="d-flex flex-wrap gap-3 text-muted small">
                        <span><i class="bi bi-hash me-1"></i><?= htmlspecialchars($s['roll_no']??'') ?></span>
                        <span><i class="bi bi-mortarboard me-1"></i><?= $s['department']??'' ?></span>
                        <span><i class="bi bi-envelope me-1"></i><?= htmlspecialchars($s['email']??'') ?></span>
                        <?php if ($s['phone']): ?><span><i class="bi bi-phone me-1"></i><?= htmlspecialchars($s['phone']) ?></span><?php endif; ?>
                    </div>
                    <div class="mt-2 d-flex gap-2 flex-wrap">
                        <?php $vc=['verified'=>'success','pending'=>'warning','rejected'=>'danger'][$s['verification_status']??'pending']??'warning'; ?>
                        <span class="badge bg-<?= $vc ?>"><i class="bi bi-shield-check me-1"></i><?= ucfirst($s['verification_status']??'pending') ?></span>
                        <span class="badge bg-<?= $s['status']==='placed'?'primary':($s['status']==='active'?'success':'secondary') ?>"><?= ucfirst($s['status']??'active') ?></span>
                    </div>
                </div>
                <a href="/placement/admin/students/edit/<?= $s['student_id']??'' ?>" class="btn btn-primary"><i class="bi bi-pencil me-2"></i>Edit</a>
            </div>
        </div>
    </div>

    <div class="col-md-4" data-aos="fade-up">
        <div class="chart-card h-100">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-mortarboard me-2"></i>Academic Info</span></div>
            <div class="chart-body p-4">
                <div class="row g-2">
                    <?php foreach ([
                        ['10th %', 'tenth_percentage', '%'],
                        ['12th %', 'twelfth_percentage', '%'],
                        ['CGPA',   'cgpa', ''],
                        ['Current Arrears','current_arrears',''],
                        ['History of Arrears','history_of_arrears',''],
                        ['Gap Years','gap_years',''],
                        ['Batch','batch',''],
                    ] as [$l,$k,$sfx]): ?>
                    <div class="col-6">
                        <div class="text-muted small"><?= $l ?></div>
                        <div class="fw-bold small"><?= htmlspecialchars($s[$k]??'-') ?><?=$sfx?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4" data-aos="fade-up">
        <div class="chart-card h-100">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-file-earmark-text me-2"></i>Applications</span></div>
            <div class="table-responsive" style="max-height:300px;overflow-y:auto">
                <table class="table table-sm table-hover mb-0">
                    <thead><tr><th>Job</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach ($applications ?? [] as $app):
                        $sc=['Applied'=>'secondary','Shortlisted'=>'primary','Interview Scheduled'=>'warning','Selected'=>'success','Rejected'=>'danger'][$app['application_status']]??'secondary';
                    ?>
                    <tr>
                        <td class="small"><?= htmlspecialchars($app['job_title']??'') ?></td>
                        <td><span class="badge bg-<?=$sc?>"><?=$app['application_status']?></span></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($applications)): ?><tr><td colspan="2" class="text-muted text-center small py-2">None</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4" data-aos="fade-up">
        <div class="chart-card h-100">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-lightning me-2"></i>Skills & Links</span></div>
            <div class="chart-body p-4">
                <?php foreach ($skills??[] as $sk): ?>
                    <span class="badge bg-dark me-1 mb-1"><?= htmlspecialchars($sk['skill_name']) ?></span>
                <?php endforeach; ?>
                <?php if (empty($skills)): ?><p class="text-muted small">No skills.</p><?php endif; ?>
                <hr class="opacity-10 my-3">
                <?php foreach ([['linkedin_url','bi-linkedin'],['github_url','bi-github'],['portfolio_url','bi-globe'],['resume_path','bi-file-pdf']] as [$k,$ic]): ?>
                    <?php if (!empty($s[$k])): ?><a href="/placement/<?= htmlspecialchars($s[$k]) ?>" target="_blank" class="btn btn-sm btn-outline-secondary me-2 mb-2"><i class="bi <?=$ic?>"></i></a><?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
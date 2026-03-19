<!-- views/student/profile/view.php -->
<?php $s = $student ?? []; ?>
<div class="row g-4">
    <!-- Profile header card -->
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card p-4">
            <div class="d-flex gap-4 align-items-center flex-wrap">
                <div class="position-relative">
                    <?php if (!empty($s['photo'])): ?>
                        <img src="/placement/<?= htmlspecialchars($s['photo']) ?>" class="rounded-circle" style="width:88px;height:88px;object-fit:cover" alt="">
                    <?php else: ?>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:88px;height:88px;background:var(--primary);font-size:2rem;font-weight:700">
                            <?= strtoupper(substr($s['name']??'?',0,1)) ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="flex-grow-1">
                    <h4 class="fw-bold mb-1"><?= htmlspecialchars($s['name'] ?? '') ?></h4>
                    <div class="d-flex flex-wrap gap-3 text-muted small">
                        <span><i class="bi bi-mortarboard me-1"></i><?= $s['department'] ?? '' ?></span>
                        <span><i class="bi bi-hash me-1"></i><?= htmlspecialchars($s['roll_no'] ?? '') ?></span>
                        <span><i class="bi bi-envelope me-1"></i><?= htmlspecialchars($s['email'] ?? '') ?></span>
                        <?php if ($s['phone']): ?><span><i class="bi bi-phone me-1"></i><?= htmlspecialchars($s['phone']) ?></span><?php endif; ?>
                    </div>
                    <div class="mt-2 d-flex gap-2 flex-wrap">
                        <?php if ($s['linkedin_url']): ?><a href="<?= htmlspecialchars($s['linkedin_url']) ?>" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-linkedin me-1"></i>LinkedIn</a><?php endif; ?>
                        <?php if ($s['github_url']): ?><a href="<?= htmlspecialchars($s['github_url']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-github me-1"></i>GitHub</a><?php endif; ?>
                        <?php if ($s['resume_path']): ?><a href="/placement/<?= htmlspecialchars($s['resume_path']) ?>" target="_blank" class="btn btn-sm btn-outline-success"><i class="bi bi-file-pdf me-1"></i>Resume</a><?php endif; ?>
                        <a href="/placement/student/profile/edit" class="btn btn-sm btn-primary ms-auto"><i class="bi bi-pencil me-1"></i>Edit Profile</a>
                    </div>
                </div>
                <div class="text-center">
                    <!-- Profile completion ring -->
                    <div style="position:relative;width:80px;height:80px">
                        <svg viewBox="0 0 36 36" style="width:80px;height:80px;transform:rotate(-90deg)">
                            <circle cx="18" cy="18" r="15" fill="none" stroke="rgba(148,163,184,0.1)" stroke-width="2.5"/>
                            <circle cx="18" cy="18" r="15" fill="none" stroke="var(--primary)" stroke-width="2.5"
                                stroke-dasharray="<?= round(($s['profile_completion']??0)/100*94.2, 1) ?> 94.2"/>
                        </svg>
                        <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);font-size:.75rem;font-weight:700">
                            <?= $s['profile_completion'] ?? 0 ?>%
                        </div>
                    </div>
                    <div class="small text-muted mt-1">Profile</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Academic Details -->
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
        <div class="chart-card h-100">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-mortarboard me-2"></i>Academics</span></div>
            <div class="chart-body p-4">
                <div class="row g-3">
                    <?php foreach ([['10th %','tenth_percentage','%'],['12th %','twelfth_percentage','%'],['CGPA','cgpa',''],['Current Arrears','current_arrears',''],['History of Arrears','history_of_arrears','']] as [$lbl,$key,$sfx]): ?>
                    <div class="col-6">
                        <div class="text-muted small"><?= $lbl ?></div>
                        <div class="fw-bold"><?= htmlspecialchars($s[$key]??'-') ?><?= $sfx ?></div>
                    </div>
                    <?php endforeach; ?>
                    <div class="col-12">
                        <div class="text-muted small">Verification</div>
                        <?php $vc=['verified'=>'success','pending'=>'warning','rejected'=>'danger'][$s['verification_status']??'pending']??'warning'; ?>
                        <span class="badge bg-<?= $vc ?>"><?= ucfirst($s['verification_status']??'pending') ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Skills -->
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="150">
        <div class="chart-card h-100">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-lightning me-2"></i>Skills</span></div>
            <div class="chart-body p-4">
                <?php foreach (($skills ?? []) as $sk):
                    $profColors=['Beginner'=>'secondary','Intermediate'=>'info','Advanced'=>'primary','Expert'=>'success'][$sk['proficiency_level']]??'secondary';
                ?>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small"><?= htmlspecialchars($sk['skill_name']) ?></span>
                        <span class="badge bg-<?= $profColors ?>"><?= $sk['proficiency_level'] ?></span>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($skills)): ?><p class="text-muted small">No skills added yet.</p><?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Achievements -->
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
        <div class="chart-card h-100">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-trophy me-2"></i>Badges</span></div>
            <div class="chart-body p-4">
                <?php foreach (($achievements ?? []) as $badge):
                    $tc=['Bronze'=>'#CD7F32','Silver'=>'#94A3B8','Gold'=>'#F59E0B','Platinum'=>'#06B6D4','Legendary'=>'#7C3AED'][$badge['badge_tier']]??'#94A3B8';
                ?>
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:<?= $tc ?>22;color:<?= $tc ?>">
                            <i class="<?= htmlspecialchars($badge['badge_icon']??'bi bi-award') ?> small"></i>
                        </div>
                        <div>
                            <div class="small fw-semibold"><?= htmlspecialchars($badge['badge_name']) ?></div>
                            <div class="text-muted" style="font-size:.7rem">+<?= $badge['xp_awarded'] ?> XP</div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($achievements)): ?><p class="text-muted small">No badges earned yet. Complete tasks to earn badges!</p><?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Projects -->
    <?php if (!empty($projects)): ?>
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-code-square me-2"></i>Projects</span></div>
            <div class="chart-body p-4">
                <div class="row g-3">
                <?php foreach ($projects as $proj): ?>
                    <div class="col-md-4">
                        <div class="p-3 rounded" style="background:var(--bg-elevated);border:1px solid rgba(255,255,255,0.07)">
                            <h6 class="fw-bold"><?= htmlspecialchars($proj['project_title']) ?></h6>
                            <p class="text-muted small mb-2"><?= htmlspecialchars($proj['description'] ?? '') ?></p>
                            <div class="small text-muted mb-2"><i class="bi bi-stack me-1"></i><?= htmlspecialchars($proj['tech_stack'] ?? '') ?></div>
                            <?php if ($proj['github_link']): ?><a href="<?= htmlspecialchars($proj['github_link']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-github me-1"></i>Code</a><?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
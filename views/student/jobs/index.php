<!-- views/student/jobs/index.php -->
<div class="row g-4">
    <!-- Search/Filter bar -->
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card p-3">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <input type="text" name="q" class="form-control" placeholder="🔍  Search jobs, companies, skills…" value="<?= htmlspecialchars($_GET['q']??'') ?>">
                </div>
                <div class="col-md-2">
                    <select name="dept" class="form-select">
                        <option value="">All Departments</option>
                        <?php foreach (['CSE','IT','ECE','EEE','MECH','CIVIL','AIDS','AIML'] as $d): ?>
                            <option value="<?=$d?>" <?=($_GET['dept']??'')===$d?'selected':''?>><?=$d?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="type" class="form-select">
                        <option value="">All Types</option>
                        <?php foreach (['Full-time','Internship','Part-time','Contract'] as $t): ?>
                            <option value="<?=$t?>" <?=($_GET['type']??'')===$t?'selected':''?>><?=$t?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Search</button>
                </div>
                <div class="col-md-2">
                    <a href="/placement/student/jobs" class="btn btn-outline-secondary w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Jobs grid -->
    <?php if (empty($jobs)): ?>
        <div class="col-12 text-center py-5 text-muted"><i class="bi bi-briefcase display-6 opacity-25 d-block mb-2"></i>No jobs match your criteria.</div>
    <?php endif; ?>
    <?php foreach (($jobs ?? []) as $job):
        $skills = json_decode($job['required_skills'] ?? '[]', true) ?: [];
        $daysLeft = (int)ceil((strtotime($job['application_deadline']) - time()) / 86400);
        $applied = in_array($job['job_id'], $appliedJobIds ?? []);
        $saved   = in_array($job['job_id'], $savedJobIds ?? []);
    ?>
    <div class="col-md-6 col-lg-4" data-aos="fade-up">
        <div class="chart-card h-100 d-flex flex-column" style="transition:.2s;cursor:pointer" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
            <div class="p-4 flex-grow-1">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h6 class="fw-bold mb-1"><?= htmlspecialchars($job['job_title']) ?></h6>
                        <div class="text-muted small"><?= htmlspecialchars($job['company_name'] ?? '') ?></div>
                    </div>
                    <?php if ($job['is_featured']): ?><span class="badge bg-warning text-dark">⭐</span><?php endif; ?>
                </div>
                <div class="d-flex gap-2 flex-wrap mb-3">
                    <span class="badge bg-dark"><?= $job['job_type'] ?></span>
                    <span class="badge bg-primary"><?= htmlspecialchars($job['location'] ?? '') ?></span>
                    <span class="badge bg-success"><?= htmlspecialchars($job['package_ctc'] ?? '') ?></span>
                </div>
                <?php foreach (array_slice($skills, 0, 4) as $sk): ?>
                    <span class="badge me-1 mb-1" style="background:rgba(37,99,235,0.15);color:var(--primary)"><?= htmlspecialchars($sk) ?></span>
                <?php endforeach; ?>
                <?php if (count($skills) > 4): ?><span class="text-muted small">+<?= count($skills)-4 ?> more</span><?php endif; ?>
            </div>
            <div class="border-top p-3 d-flex justify-content-between align-items-center" style="border-color:rgba(255,255,255,0.07)!important">
                <span class="badge <?= $daysLeft<=3?'bg-danger':($daysLeft<=7?'bg-warning text-dark':'bg-secondary') ?>"><?= $daysLeft>0?$daysLeft.'d left':'Expired' ?></span>
                <div class="d-flex gap-2">
                    <!-- Save/unsave -->
                    <form method="POST" action="/placement/student/jobs/save/<?= $job['job_id'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= $csrf ?? '' ?>">
                        <button class="btn btn-sm <?= $saved?'btn-warning':'btn-outline-secondary' ?>" title="<?= $saved?'Unsave':'Save' ?>">
                            <i class="bi bi-bookmark<?= $saved?'-fill':'' ?>"></i>
                        </button>
                    </form>
                    <?php if ($applied): ?>
                        <span class="btn btn-sm btn-success disabled"><i class="bi bi-check2 me-1"></i>Applied</span>
                    <?php elseif ($daysLeft > 0): ?>
                        <a href="/placement/student/jobs/view/<?= $job['job_id'] ?>" class="btn btn-sm btn-primary">Apply</a>
                    <?php else: ?>
                        <span class="btn btn-sm btn-secondary disabled">Closed</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
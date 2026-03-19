<!-- views/admin/applications/view.php -->
<?php $sc=['Applied'=>'secondary','Under Review'=>'info','Shortlisted'=>'primary','Interview Scheduled'=>'warning','Selected'=>'success','Rejected'=>'danger'][$app['application_status']??'']??'secondary'; ?>
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card p-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <h4 class="fw-bold mb-1"><?= htmlspecialchars($app['student_name']??'') ?></h4>
                    <div class="text-muted small d-flex gap-3 flex-wrap">
                        <span><?= htmlspecialchars($app['department']??'') ?></span>
                        <span>CGPA: <?= number_format($app['cgpa']??0,2) ?></span>
                        <span>Job: <?= htmlspecialchars($app['job_title']??'') ?></span>
                        <span>Company: <?= htmlspecialchars($app['company_name']??'') ?></span>
                    </div>
                </div>
                <span class="badge bg-<?=$sc?> fs-6"><?= $app['application_status']??'' ?></span>
            </div>
        </div>
    </div>
    <div class="col-md-6" data-aos="fade-up">
        <div class="chart-card h-100">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-person me-2"></i>Student Info</span></div>
            <div class="chart-body p-4">
                <?php foreach ([['Email',$app['email']??''],['Phone',$app['phone']??''],['Roll No',$app['roll_no']??''],['CGPA',$app['cgpa']??''],['10th %',$app['tenth_percentage']??''],['12th %',$app['twelfth_percentage']??''],['Arrears',$app['current_arrears']??0],['Applied On',date('d M Y', strtotime($app['applied_at']??'now'))]] as [$l,$v]): ?>
                    <div class="d-flex justify-content-between mb-2 small"><span class="text-muted"><?=$l?></span><span class="fw-semibold"><?= htmlspecialchars($v??'-') ?></span></div>
                <?php endforeach; ?>
                <?php if (!empty($app['resume_path'])): ?>
                    <a href="/placement/<?= htmlspecialchars($app['resume_path']) ?>" target="_blank" class="btn btn-sm btn-outline-primary mt-2"><i class="bi bi-file-pdf me-1"></i>View Resume</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-6" data-aos="fade-up">
        <div class="chart-card h-100">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-arrow-repeat me-2"></i>Update Status</span></div>
            <div class="chart-body p-4">
                <form method="POST" action="/placement/admin/applications/update/<?= $app['application_id']??'' ?>">
                    <input type="hidden" name="csrf_token" value="<?= $csrf??'' ?>">
                    <label class="form-label small fw-semibold">Status</label>
                    <select name="status" class="form-select mb-3">
                        <?php foreach (['Applied','Under Review','Shortlisted','Interview Scheduled','Selected','Rejected'] as $st): ?>
                            <option <?= ($app['application_status']??'')===$st?'selected':'' ?>><?=$st?></option>
                        <?php endforeach; ?>
                    </select>
                    <label class="form-label small fw-semibold">Notes</label>
                    <textarea name="notes" class="form-control mb-3" rows="3" placeholder="Admin notes..."></textarea>
                    <button class="btn btn-primary"><i class="bi bi-save me-2"></i>Update</button>
                </form>
            </div>
        </div>
    </div>
</div>
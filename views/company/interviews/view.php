<?php // views/company/interviews/view.php ?>
<?php $iv = $interview ?? []; ?>
<div class="row g-4 justify-content-center">
    <div class="col-lg-8" data-aos="fade-up">
        <div class="chart-card mb-4 p-4" style="background:rgba(245,158,11,0.07);border-color:rgba(245,158,11,0.3)">
            <div class="d-flex gap-4 align-items-center flex-wrap">
                <div class="text-center" style="min-width:80px">
                    <div class="fw-bold" style="font-size:2rem;color:var(--primary)"><?= date('d', strtotime($iv['interview_date']??'now')) ?></div>
                    <div class="text-muted small"><?= date('M Y', strtotime($iv['interview_date']??'now')) ?></div>
                </div>
                <div class="flex-grow-1">
                    <h5 class="fw-bold mb-1"><?= htmlspecialchars($iv['student_name']??'') ?></h5>
                    <div class="d-flex gap-3 flex-wrap text-muted small">
                        <span><i class="bi bi-briefcase me-1"></i><?= htmlspecialchars($iv['job_title']??'') ?></span>
                        <span><i class="bi bi-clock me-1"></i><?= date('g:i A', strtotime($iv['interview_time']??'00:00')) ?></span>
                        <span><i class="bi bi-camera-video me-1"></i><?= htmlspecialchars($iv['interview_mode']??'') ?></span>
                    </div>
                    <div class="mt-2">
                        <?php $sc=['Scheduled'=>'warning','Completed'=>'success','Cancelled'=>'danger','Rescheduled'=>'info'][$iv['status']]??'secondary'; ?>
                        <span class="badge bg-<?=$sc?> me-2"><?= $iv['status']??'' ?></span>
                        <span class="badge bg-dark">Round <?= $iv['round_number']??1 ?> · <?= $iv['round_type']??'' ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="chart-card mb-4">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-info-circle me-2"></i>Interview Details</span></div>
            <div class="chart-body p-4">
                <div class="row g-3">
                <?php foreach ([['Interviewer',$iv['interviewer_name']??''],['Meeting Link',$iv['meeting_link']??''],['Location',$iv['interview_location']??''],['Platform/Venue',$iv['meeting_platform']??$iv['interview_location']??'']] as [$l,$v]): ?>
                    <?php if ($v): ?>
                    <div class="col-md-6">
                        <div class="text-muted small"><?=$l?></div>
                        <?php if (str_starts_with($v,'http')): ?>
                            <a href="<?= htmlspecialchars($v) ?>" target="_blank" class="btn btn-sm btn-primary mt-1"><i class="bi bi-camera-video me-1"></i>Join Meeting</a>
                        <?php else: ?>
                            <div class="fw-semibold small"><?= htmlspecialchars($v) ?></div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                <?php endforeach; ?>
                <?php if ($iv['instructions']??''): ?>
                    <div class="col-12"><div class="text-muted small">Instructions</div>
                        <div class="alert alert-dark border-0 mt-1 small"><?= htmlspecialchars($iv['instructions']) ?></div>
                    </div>
                <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Update status -->
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-arrow-repeat me-2"></i>Update Status</span></div>
            <div class="chart-body p-4">
                <form method="POST" action="/placement/company/interviews/update/<?= $iv['interview_id']??'' ?>">
                    <input type="hidden" name="csrf_token" value="<?=$csrf??''?>">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <select name="status" class="form-select">
                                <?php foreach (['Scheduled','Completed','Cancelled','Rescheduled','No Show'] as $st): ?>
                                    <option <?=($iv['status']??'')===$st?'selected':''?>><?=$st?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <select name="result" class="form-select">
                                <option value="">Result</option>
                                <?php foreach (['Pass','Fail','On Hold','N/A'] as $r): ?><option><?=$r?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3"><button class="btn btn-primary w-100">Update</button></div>
                        <div class="col-12"><textarea name="feedback" class="form-control" rows="2" placeholder="Feedback / notes..."></textarea></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
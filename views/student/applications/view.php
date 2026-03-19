<!-- views/student/applications/view.php -->
<?php
$sc = ['Applied'=>'secondary','Under Review'=>'info','Shortlisted'=>'primary','Interview Scheduled'=>'warning','Selected'=>'success','Rejected'=>'danger','Offer Received'=>'teal','Accepted'=>'success'][$app['application_status']??''] ?? 'secondary';
?>
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card p-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <h4 class="fw-bold mb-1"><?= htmlspecialchars($app['job_title']??'') ?></h4>
                    <div class="d-flex gap-3 text-muted small flex-wrap">
                        <span><i class="bi bi-building me-1"></i><?= htmlspecialchars($app['company_name']??'') ?></span>
                        <span><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($app['location']??'') ?></span>
                        <span><i class="bi bi-currency-rupee me-1"></i><?= htmlspecialchars($app['package_ctc']??'') ?></span>
                    </div>
                </div>
                <span class="badge bg-<?=$sc?> fs-6"><?= $app['application_status']??'' ?></span>
            </div>
        </div>
    </div>

    <!-- Application progress timeline -->
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card p-4">
            <h6 class="fw-bold mb-4"><i class="bi bi-list-timeline me-2"></i>Application Progress</h6>
            <?php
            $allSteps = ['Applied', 'Under Review', 'Shortlisted', 'Interview Scheduled', 'Selected', 'Offer Received', 'Accepted'];
            $curIdx = array_search($app['application_status']??'', $allSteps);
            if ($curIdx === false && $app['application_status'] === 'Rejected') $curIdx = 2; // stopped at shortlist
            $curIdx = $curIdx ?: 0;
            ?>
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <?php foreach ($allSteps as $i => $step):
                    $done  = ($curIdx !== false && $i <= $curIdx);
                    $curr  = ($i === $curIdx);
                    $color = $done ? 'var(--primary)' : 'rgba(148,163,184,0.2)';
                ?>
                <div class="text-center" style="flex:1;min-width:70px">
                    <div class="rounded-circle mx-auto mb-1 d-flex align-items-center justify-content-center" style="width:32px;height:32px;background:<?=$color?>;border:2px solid <?= $curr?'var(--primary)':'transparent' ?>">
                        <?php if ($done): ?><i class="bi bi-check2 text-white small"></i><?php endif; ?>
                    </div>
                    <div style="font-size:.65rem;color:<?= $done?'var(--text-primary)':'#64748B' ?>"><?= $step === 'Interview Scheduled' ? 'Interview' : $step ?></div>
                </div>
                <?php if ($i < count($allSteps)-1): ?>
                    <div style="flex:0.5;height:2px;background:<?= $i < $curIdx ? 'var(--primary)' : 'rgba(148,163,184,0.2)' ?>;margin-top:-18px"></div>
                <?php endif; ?>
                <?php endforeach; ?>
            </div>
            <?php if (($app['application_status']??'') === 'Rejected'): ?>
                <div class="alert alert-danger border-0 mt-3 small">Your application was not selected this time. Keep applying — we see that your profile is strong!</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-6" data-aos="fade-up">
        <div class="chart-card h-100">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-info-circle me-2"></i>Application Details</span></div>
            <div class="chart-body p-4">
                <?php foreach ([['Applied On',date('d M Y H:i',strtotime($app['applied_at']??'now'))],['Job Type',$app['job_type']??''],['Package',$app['package_ctc']??''],['Location',$app['location']??''],['Application ID','#'.$app['application_id']]] as [$l,$v]): ?>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted"><?=$l?></span><span class="fw-semibold"><?= htmlspecialchars($v) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Interview info if scheduled -->
    <?php if (!empty($interview)): ?>
    <div class="col-md-6" data-aos="fade-up">
        <div class="chart-card h-100" style="border-color:rgba(245,158,11,0.4)">
            <div class="chart-header" style="border-color:rgba(245,158,11,0.2)"><span class="chart-title text-warning"><i class="bi bi-camera-video me-2"></i>Interview Details</span></div>
            <div class="chart-body p-4">
                <?php foreach ([['Date',date('D, d M Y', strtotime($interview['interview_date']))],['Time',date('g:i A',strtotime($interview['interview_time']))],['Mode',$interview['interview_mode']],['Round','R'.$interview['round_number'].' · '.$interview['round_type']],['Interviewer',$interview['interviewer_name']??'']] as [$l,$v]): ?>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted"><?=$l?></span><span class="fw-semibold"><?= htmlspecialchars($v) ?></span>
                    </div>
                <?php endforeach; ?>
                <?php if (!empty($interview['meeting_link'])): ?>
                    <a href="<?= htmlspecialchars($interview['meeting_link']) ?>" target="_blank" class="btn btn-warning w-100 mt-2"><i class="bi bi-camera-video me-2"></i>Join Meeting</a>
                <?php endif; ?>
                <?php if (!empty($interview['instructions'])): ?>
                    <div class="alert alert-dark border-0 mt-3 small"><i class="bi bi-info-circle me-1"></i><?= htmlspecialchars($interview['instructions']) ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
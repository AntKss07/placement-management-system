<!-- views/student/interviews/index.php -->
<div class="row g-4">
    <!-- Upcoming interviews alert -->
    <?php $upcoming = array_filter($interviews??[], fn($i)=>$i['interview_date']>=date('Y-m-d') && $i['status']==='Scheduled'); ?>
    <?php if ($upcoming): ?>
    <div class="col-12" data-aos="fade-up">
        <div class="alert d-flex gap-2 align-items-center fw-semibold" style="background:rgba(245,158,11,0.12);border-color:rgba(245,158,11,0.4);border-radius:12px">
            <i class="bi bi-alarm-fill text-warning fs-5"></i>
            You have <?= count($upcoming) ?> upcoming interview(s). Stay prepared!
        </div>
    </div>
    <?php endif; ?>

    <div class="col-12" data-aos="fade-up">
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-camera-video me-2"></i>My Interviews</span></div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Company</th><th>Job</th><th>Date & Time</th><th>Mode</th><th>Round</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach (($interviews ?? []) as $iv):
                        $sc = ['Scheduled'=>'warning','Completed'=>'success','Cancelled'=>'danger','Rescheduled'=>'info','No Show'=>'secondary'][$iv['status']] ?? 'secondary';
                        $isUpcoming = $iv['interview_date'] >= date('Y-m-d') && $iv['status'] === 'Scheduled';
                        $isToday = $iv['interview_date'] === date('Y-m-d');
                    ?>
                        <tr>
                            <td>
                                <strong class="small"><?= htmlspecialchars($iv['company_name'] ?? '') ?></strong>
                                <?php if ($isToday): ?><span class="badge bg-warning text-dark ms-1">Today!</span><?php endif; ?>
                            </td>
                            <td class="small"><?= htmlspecialchars($iv['job_title'] ?? '') ?></td>
                            <td>
                                <div class="fw-semibold small"><?= date('D, d M Y', strtotime($iv['interview_date'])) ?></div>
                                <small class="text-muted"><?= date('g:i A', strtotime($iv['interview_time'])) ?></small>
                            </td>
                            <td>
                                <?php $mc=['Online'=>'info','Offline'=>'secondary','Hybrid'=>'warning'][$iv['interview_mode']]??'secondary'; ?>
                                <span class="badge bg-<?= $mc ?>"><?= $iv['interview_mode'] ?></span>
                            </td>
                            <td>
                                <span class="badge bg-dark">R<?= $iv['round_number'] ?> · <?= $iv['round_type'] ?></span>
                            </td>
                            <td><span class="badge bg-<?= $sc ?>"><?= $iv['status'] ?></span></td>
                            <td>
                                <?php if ($isUpcoming && !empty($iv['meeting_link'])): ?>
                                    <a href="<?= htmlspecialchars($iv['meeting_link']) ?>" target="_blank" class="btn btn-sm btn-primary">
                                        <i class="bi bi-camera-video me-1"></i>Join
                                    </a>
                                <?php endif; ?>
                                <?php if (!empty($iv['instructions'])): ?>
                                    <button class="btn btn-sm btn-outline-secondary ms-1" data-bs-toggle="tooltip" title="<?= htmlspecialchars($iv['instructions']) ?>">
                                        <i class="bi bi-info-circle"></i>
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($interviews)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-5">
                            <i class="bi bi-camera-video display-6 d-block mb-2 opacity-25"></i>
                            No interviews scheduled yet. Keep applying!
                        </td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
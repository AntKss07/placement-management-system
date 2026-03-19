<!-- views/company/interviews/index.php -->
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <!-- Today's count -->
        <?php $today = array_filter($interviews??[], fn($i)=>$i['interview_date']===date('Y-m-d')); ?>
        <?php if ($today): ?>
        <div class="alert d-flex gap-2 align-items-center fw-semibold mb-3" style="background:rgba(245,158,11,0.12);border-color:rgba(245,158,11,0.4);border-radius:12px">
            <i class="bi bi-camera-video-fill text-warning fs-5"></i>
            <?= count($today) ?> interview(s) scheduled for today!
        </div>
        <?php endif; ?>

        <!-- Tabs -->
        <div class="d-flex gap-2 mb-3">
            <?php foreach ([''=>'All','Scheduled'=>'Upcoming','Completed'=>'Completed','Cancelled'=>'Cancelled'] as $v=>$l): ?>
                <a href="?status=<?=$v?>" class="btn btn-sm <?= ($_GET['status']??'')===$v?'btn-primary':'btn-outline-secondary' ?>"><?=$l?></a>
            <?php endforeach; ?>
        </div>

        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-camera-video me-2"></i>Interviews (<?= count($interviews??[]) ?>)</span></div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Student</th><th>Job</th><th>Date & Time</th><th>Mode</th><th>Round</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach (($interviews ?? []) as $iv):
                        $sc = ['Scheduled'=>'warning','Completed'=>'success','Cancelled'=>'danger','Rescheduled'=>'info','No Show'=>'secondary'][$iv['status']] ?? 'secondary';
                        $today = $iv['interview_date'] === date('Y-m-d');
                    ?>
                        <tr class="<?= $today ? 'table-warning bg-opacity-10' : '' ?>">
                            <td>
                                <strong class="small"><?= htmlspecialchars($iv['student_name']) ?></strong>
                                <?php if ($today): ?><span class="badge bg-warning text-dark ms-1">Today</span><?php endif; ?>
                            </td>
                            <td class="small"><?= htmlspecialchars($iv['job_title'] ?? '') ?></td>
                            <td>
                                <div class="fw-semibold small"><?= date('d M Y', strtotime($iv['interview_date'])) ?></div>
                                <small class="text-muted"><?= date('g:i A', strtotime($iv['interview_time'])) ?></small>
                            </td>
                            <td>
                                <span class="badge bg-<?= $iv['interview_mode']==='Online'?'info':($iv['interview_mode']==='Offline'?'secondary':'warning') ?>">
                                    <?= $iv['interview_mode'] ?>
                                </span>
                            </td>
                            <td><span class="badge bg-dark">Round <?= $iv['round_number'] ?> · <?= $iv['round_type'] ?></span></td>
                            <td><span class="badge bg-<?= $sc ?>"><?= $iv['status'] ?></span></td>
                            <td>
                                <?php if ($iv['meeting_link']): ?>
                                    <a href="<?= htmlspecialchars($iv['meeting_link']) ?>" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-camera-video me-1"></i>Join</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($interviews)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-5">No interviews scheduled yet.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
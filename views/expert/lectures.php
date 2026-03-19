<?php // views/expert/lectures.php ?>
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card mb-4">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-plus-circle me-2"></i>Schedule Lecture</span></div>
            <div class="chart-body p-4">
                <form method="POST" action="/placement/expert/lectures/create">
                    <input type="hidden" name="csrf_token" value="<?= $csrf??'' ?>">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label small fw-semibold">Topic *</label><input type="text" name="topic" class="form-control" required placeholder="e.g. Industry Trends in AI"></div>
                        <div class="col-md-3"><label class="form-label small fw-semibold">Date *</label><input type="date" name="scheduled_date" class="form-control" required min="<?= date('Y-m-d') ?>"></div>
                        <div class="col-md-3"><label class="form-label small fw-semibold">Mode</label><select name="mode" class="form-select"><option>Online</option><option>Offline</option></select></div>
                        <div class="col-12"><label class="form-label small fw-semibold">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
                        <div class="col-12"><button class="btn btn-primary"><i class="bi bi-calendar-plus me-2"></i>Schedule</button></div>
                    </div>
                </form>
            </div>
        </div>
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-camera-video me-2"></i>My Lectures</span></div>
            <div class="table-responsive"><table class="table table-hover datatable mb-0">
                <thead><tr><th>Topic</th><th>Date</th><th>Mode</th><th>Attendees</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($lectures??[] as $l):
                    $sc=['scheduled'=>'warning','completed'=>'success','cancelled'=>'danger'][$l['status']??'scheduled']??'warning';
                ?><tr>
                    <td class="small fw-semibold"><?= htmlspecialchars($l['topic']) ?></td>
                    <td><small><?= date('d M Y', strtotime($l['scheduled_date'])) ?></small></td>
                    <td><span class="badge bg-<?= $l['mode']==='Online'?'info':'secondary' ?>"><?= $l['mode'] ?></span></td>
                    <td class="text-center"><?= $l['attendee_count']??0 ?></td>
                    <td><span class="badge bg-<?=$sc?>"><?= ucfirst($l['status']??'scheduled') ?></span></td>
                </tr><?php endforeach; ?>
                <?php if (empty($lectures)): ?><tr><td colspan="5" class="text-center text-muted py-5">No lectures yet.</td></tr><?php endif; ?>
                </tbody>
            </table></div>
        </div>
    </div>
</div>
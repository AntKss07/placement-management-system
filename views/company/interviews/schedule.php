<!-- views/company/interviews/schedule.php -->
<div class="row g-4 justify-content-center">
    <div class="col-lg-8" data-aos="fade-up">
        <?php if ($app): ?>
        <!-- Applicant summary card -->
        <div class="chart-card mb-4 p-4" style="background:rgba(37,99,235,0.08);border-color:rgba(37,99,235,0.3)">
            <div class="d-flex gap-3 align-items-center">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:52px;height:52px;background:var(--primary);font-size:1.3rem;font-weight:700">
                    <?= strtoupper(substr($app['student_name']??'?',0,1)) ?>
                </div>
                <div>
                    <h6 class="fw-bold mb-0"><?= htmlspecialchars($app['student_name']) ?></h6>
                    <small class="text-muted">Application #<?= $app['application_id'] ?> · Status: <?= $app['application_status'] ?></small>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-calendar-plus me-2"></i>Schedule Interview</span></div>
            <div class="chart-body p-4">
                <form method="POST" action="/placement/company/interviews/schedule">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?? '' ?>">
                    <input type="hidden" name="application_id" value="<?= $app['application_id'] ?? '' ?>">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Interview Date *</label>
                            <input type="date" name="interview_date" class="form-control" required min="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Time *</label>
                            <input type="time" name="interview_time" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Mode *</label>
                            <select name="interview_mode" class="form-select" id="modeSelect" onchange="toggleLink(this.value)">
                                <option value="Online">Online</option>
                                <option value="Offline">Offline</option>
                                <option value="Hybrid">Hybrid</option>
                            </select>
                        </div>
                        <div class="col-md-6" id="meetingLinkDiv">
                            <label class="form-label small fw-semibold">Meeting Link</label>
                            <input type="url" name="meeting_link" class="form-control" placeholder="https://meet.google.com/...">
                        </div>
                        <div class="col-md-6" id="locationDiv" style="display:none">
                            <label class="form-label small fw-semibold">Venue / Location</label>
                            <input type="text" name="interview_location" class="form-control" placeholder="HR office, 3rd floor...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Interviewer Name</label>
                            <input type="text" name="interviewer_name" class="form-control" placeholder="e.g. Priya Sharma">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Round Number</label>
                            <select name="round_number" class="form-select">
                                <?php for ($r=1;$r<=5;$r++): ?><option value="<?=$r?>"><?=$r?></option><?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Round Type</label>
                            <select name="round_type" class="form-select">
                                <?php foreach (['Technical','HR','Aptitude','Group Discussion','Final'] as $rt): ?>
                                    <option><?=$rt?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Instructions / Notes for Student</label>
                            <textarea name="instructions" class="form-control" rows="3" placeholder="Bring original documents, dress code, topics to prepare..."></textarea>
                        </div>
                        <div class="col-12 d-flex gap-2 pt-1">
                            <button type="submit" class="btn btn-primary px-5"><i class="bi bi-calendar-check me-2"></i>Schedule Interview</button>
                            <a href="/placement/company/applications" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
function toggleLink(mode) {
    document.getElementById('meetingLinkDiv').style.display = mode === 'Offline' ? 'none' : 'block';
    document.getElementById('locationDiv').style.display = mode === 'Online' ? 'none' : 'block';
}
</script>
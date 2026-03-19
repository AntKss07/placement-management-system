<!-- views/admin/students/edit.php -->
<?php $s = $student ?? []; ?>
<div class="row g-4 justify-content-center">
    <div class="col-lg-9" data-aos="fade-up">
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-pencil me-2"></i>Edit Student: <?= htmlspecialchars($s['name']??'') ?></span></div>
            <div class="chart-body p-4">
                <form method="POST" action="/placement/admin/students/edit/<?= $s['student_id']??'' ?>">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?? '' ?>">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label small fw-semibold">Full Name *</label><input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($s['name']??'') ?>"></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Roll Number</label><input type="text" name="roll_no" class="form-control" value="<?= htmlspecialchars($s['roll_no']??'') ?>"></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Email</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($s['email']??'') ?>"></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Phone</label><input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($s['phone']??'') ?>"></div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">Department</label>
                            <select name="department" class="form-select">
                                <?php foreach (['CSE','IT','ECE','EEE','MECH','CIVIL','AIDS','AIML'] as $d): ?>
                                    <option <?= ($s['department']??'')===$d?'selected':'' ?>><?=$d?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">Status</label>
                            <select name="status" class="form-select">
                                <?php foreach (['active','placed','inactive','alumni'] as $st): ?>
                                    <option <?= ($s['status']??'')===$st?'selected':'' ?>><?=$st?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">Verification</label>
                            <select name="verification_status" class="form-select">
                                <?php foreach (['pending','verified','rejected'] as $vs): ?>
                                    <option <?= ($s['verification_status']??'')===$vs?'selected':'' ?>><?=$vs?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3"><label class="form-label small fw-semibold">10th %</label><input type="number" step="0.01" name="tenth_percentage" class="form-control" value="<?= $s['tenth_percentage']??'' ?>"></div>
                        <div class="col-md-3"><label class="form-label small fw-semibold">12th %</label><input type="number" step="0.01" name="twelfth_percentage" class="form-control" value="<?= $s['twelfth_percentage']??'' ?>"></div>
                        <div class="col-md-3"><label class="form-label small fw-semibold">CGPA</label><input type="number" step="0.01" name="cgpa" class="form-control" value="<?= $s['cgpa']??'' ?>"></div>
                        <div class="col-md-3"><label class="form-label small fw-semibold">Current Arrears</label><input type="number" name="current_arrears" class="form-control" value="<?= $s['current_arrears']??0 ?>"></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">New Password <small class="text-muted">(leave blank to keep)</small></label><input type="password" name="password" class="form-control"></div>
                        <div class="col-12 d-flex gap-2 pt-2">
                            <button type="submit" class="btn btn-primary px-5"><i class="bi bi-save me-2"></i>Save Changes</button>
                            <a href="/placement/admin/students" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
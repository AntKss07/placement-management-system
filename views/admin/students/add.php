<!-- views/admin/students/add.php -->
<div class="row g-4 justify-content-center">
    <div class="col-lg-9" data-aos="fade-up">
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-person-plus me-2"></i>Add Student</span></div>
            <div class="chart-body p-4">
                <form method="POST" action="/placement/admin/students/add">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?? '' ?>">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label small fw-semibold">Full Name *</label><input type="text" name="name" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Roll Number *</label><input type="text" name="roll_no" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Email *</label><input type="email" name="email" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Phone</label><input type="tel" name="phone" class="form-control"></div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">Department *</label>
                            <select name="department" class="form-select" required>
                                <?php foreach (['CSE','IT','ECE','EEE','MECH','CIVIL','AIDS','AIML'] as $d): ?><option><?=$d?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">Batch (Year)</label><input type="number" name="batch" class="form-control" value="<?= date('Y') ?>"></div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">Gender</label>
                            <select name="gender" class="form-select"><option>Male</option><option>Female</option><option>Other</option></select>
                        </div>
                        <div class="col-md-3"><label class="form-label small fw-semibold">10th %</label><input type="number" step="0.01" name="tenth_percentage" class="form-control"></div>
                        <div class="col-md-3"><label class="form-label small fw-semibold">12th %</label><input type="number" step="0.01" name="twelfth_percentage" class="form-control"></div>
                        <div class="col-md-3"><label class="form-label small fw-semibold">CGPA</label><input type="number" step="0.01" name="cgpa" class="form-control"></div>
                        <div class="col-md-3"><label class="form-label small fw-semibold">Current Arrears</label><input type="number" name="current_arrears" class="form-control" value="0"></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Password *</label><input type="password" name="password" class="form-control" required placeholder="Min 8 chars"></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">City</label><input type="text" name="city" class="form-control"></div>
                        <div class="col-12 d-flex gap-2 pt-2">
                            <button type="submit" class="btn btn-primary px-5"><i class="bi bi-plus-circle me-2"></i>Add Student</button>
                            <a href="/placement/admin/students" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- views/student/profile/edit.php -->
<?php $s = $student ?? []; ?>
<div class="row g-4 justify-content-center">
    <div class="col-lg-9" data-aos="fade-up">
        <form method="POST" action="/placement/student/profile/save" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= $csrf ?? '' ?>">

            <!-- Personal Info -->
            <div class="chart-card mb-4">
                <div class="chart-header"><span class="chart-title"><i class="bi bi-person me-2"></i>Personal Information</span></div>
                <div class="chart-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label small fw-semibold">Full Name</label>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($s['name']??'') ?>" required></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Phone</label>
                            <input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($s['phone']??'') ?>"></div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">Date of Birth</label>
                            <input type="date" name="dob" class="form-control" value="<?= $s['dob']??'' ?>"></div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">Gender</label>
                            <select name="gender" class="form-select">
                                <?php foreach (['Male','Female','Other'] as $g): ?>
                                    <option <?= ($s['gender']??'')===$g?'selected':'' ?>><?=$g?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">City</label>
                            <input type="text" name="city" class="form-control" value="<?= htmlspecialchars($s['city']??'') ?>"></div>
                        <div class="col-12"><label class="form-label small fw-semibold">Address</label>
                            <textarea name="address" class="form-control" rows="2"><?= htmlspecialchars($s['address']??'') ?></textarea></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Photo</label>
                            <input type="file" name="photo" class="form-control" accept="image/*"></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Resume (PDF)</label>
                            <input type="file" name="resume" class="form-control" accept=".pdf">
                            <?php if (!empty($s['resume_path'])): ?><small class="text-success d-block mt-1"><i class="bi bi-check-circle me-1"></i>Resume uploaded</small><?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Academic Info -->
            <div class="chart-card mb-4">
                <div class="chart-header"><span class="chart-title"><i class="bi bi-mortarboard me-2"></i>Academic Information</span></div>
                <div class="chart-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4"><label class="form-label small fw-semibold">10th Percentage</label>
                            <input type="number" step="0.01" name="tenth_percentage" class="form-control" value="<?= $s['tenth_percentage']??'' ?>"></div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">12th Percentage</label>
                            <input type="number" step="0.01" name="twelfth_percentage" class="form-control" value="<?= $s['twelfth_percentage']??'' ?>"></div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">CGPA</label>
                            <input type="number" step="0.01" name="cgpa" class="form-control" value="<?= $s['cgpa']??'' ?>"></div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">Current Arrears</label>
                            <input type="number" name="current_arrears" class="form-control" value="<?= $s['current_arrears']??0 ?>"></div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">History of Arrears</label>
                            <input type="number" name="history_of_arrears" class="form-control" value="<?= $s['history_of_arrears']??0 ?>"></div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">Gap Years</label>
                            <input type="number" name="gap_years" class="form-control" value="<?= $s['gap_years']??0 ?>"></div>
                    </div>
                </div>
            </div>

            <!-- Social Links -->
            <div class="chart-card mb-4">
                <div class="chart-header"><span class="chart-title"><i class="bi bi-link-45deg me-2"></i>Online Profiles</span></div>
                <div class="chart-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label small fw-semibold"><i class="bi bi-linkedin me-1"></i>LinkedIn URL</label>
                            <input type="url" name="linkedin_url" class="form-control" value="<?= htmlspecialchars($s['linkedin_url']??'') ?>"></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold"><i class="bi bi-github me-1"></i>GitHub URL</label>
                            <input type="url" name="github_url" class="form-control" value="<?= htmlspecialchars($s['github_url']??'') ?>"></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold"><i class="bi bi-globe me-1"></i>Portfolio URL</label>
                            <input type="url" name="portfolio_url" class="form-control" value="<?= htmlspecialchars($s['portfolio_url']??'') ?>"></div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-5"><i class="bi bi-save me-2"></i>Save Profile</button>
                <a href="/placement/student/profile" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
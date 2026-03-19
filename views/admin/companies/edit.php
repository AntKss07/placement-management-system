<!-- views/admin/companies/edit.php -->
<?php $c = $company ?? []; ?>
<div class="row g-4 justify-content-center">
    <div class="col-lg-9" data-aos="fade-up">
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-pencil me-2"></i>Edit Company: <?= htmlspecialchars($c['name']??'') ?></span></div>
            <div class="chart-body p-4">
                <form method="POST" action="/placement/admin/companies/edit/<?= $c['company_id']??'' ?>" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?? '' ?>">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label small fw-semibold">Company Name *</label><input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($c['name']??'') ?>"></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Industry</label><input type="text" name="industry" class="form-control" value="<?= htmlspecialchars($c['industry']??'') ?>"></div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">City</label><input type="text" name="city" class="form-control" value="<?= htmlspecialchars($c['city']??'') ?>"></div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">State</label><input type="text" name="state" class="form-control" value="<?= htmlspecialchars($c['state']??'') ?>"></div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">Founded Year</label><input type="number" name="founded_year" class="form-control" value="<?= $c['founded_year']??'' ?>"></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Website</label><input type="url" name="website" class="form-control" value="<?= htmlspecialchars($c['website']??'') ?>"></div>
                        <div class="col-md-3"><label class="form-label small fw-semibold">Employees</label>
                            <select name="employee_count" class="form-select">
                                <?php foreach (['1-10','11-50','51-200','201-500','501-1000','1000+'] as $e): ?>
                                    <option <?= $c['employee_count']===$e?'selected':'' ?>><?=$e?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3"><label class="form-label small fw-semibold">Status</label>
                            <select name="status" class="form-select">
                                <option value="active" <?= ($c['status']??'')==='active'?'selected':'' ?>>Active</option>
                                <option value="inactive" <?= ($c['status']??'')==='inactive'?'selected':'' ?>>Inactive</option>
                                <option value="blacklisted" <?= ($c['status']??'')==='blacklisted'?'selected':'' ?>>Blacklisted</option>
                            </select>
                        </div>
                        <div class="col-12"><label class="form-label small fw-semibold">About</label><textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($c['description']??'') ?></textarea></div>
                        <div class="col-12 border-top pt-3 mt-1"><h6 class="small text-muted fw-bold">HR CONTACT</h6></div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">HR Name</label><input type="text" name="hr_name" class="form-control" value="<?= htmlspecialchars($c['hr_name']??'') ?>"></div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">HR Email</label><input type="email" name="hr_email" class="form-control" value="<?= htmlspecialchars($c['hr_email']??'') ?>"></div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">HR Phone</label><input type="tel" name="hr_phone" class="form-control" value="<?= htmlspecialchars($c['hr_phone']??'') ?>"></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">New Password <small class="text-muted">(leave blank to keep)</small></label><input type="password" name="hr_password" class="form-control" placeholder="••••••••"></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Logo</label><input type="file" name="logo" class="form-control" accept="image/*"></div>
                        <div class="col-12 d-flex gap-2 pt-2">
                            <button type="submit" class="btn btn-primary px-5"><i class="bi bi-save me-2"></i>Save Changes</button>
                            <a href="/placement/admin/companies" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
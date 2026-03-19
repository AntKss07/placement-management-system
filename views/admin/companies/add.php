<!-- views/admin/companies/add.php -->
<div class="row g-4 justify-content-center">
    <div class="col-lg-9" data-aos="fade-up">
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-building-add me-2"></i>Add Company</span></div>
            <div class="chart-body p-4">
                <form method="POST" action="/placement/admin/companies/add" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?? '' ?>">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label small fw-semibold">Company Name *</label>
                            <input type="text" name="name" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Industry</label>
                            <input type="text" name="industry" class="form-control" placeholder="e.g. Information Technology"></div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">City</label>
                            <input type="text" name="city" class="form-control"></div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">State</label>
                            <input type="text" name="state" class="form-control"></div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">Founded Year</label>
                            <input type="number" name="founded_year" class="form-control" min="1900" max="<?= date('Y') ?>"></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Website</label>
                            <input type="url" name="website" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Employee Count</label>
                            <select name="employee_count" class="form-select">
                                <option value="">Select</option>
                                <?php foreach (['1-10','11-50','51-200','201-500','501-1000','1000+'] as $e): ?>
                                    <option><?=$e?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12"><label class="form-label small fw-semibold">About Company</label>
                            <textarea name="description" class="form-control" rows="3"></textarea></div>
                        <div class="col-12 border-top pt-3 mt-1"><h6 class="small text-muted fw-bold">HR CONTACT</h6></div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">HR Name</label>
                            <input type="text" name="hr_name" class="form-control"></div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">HR Email *</label>
                            <input type="email" name="hr_email" class="form-control" required></div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">HR Password *</label>
                            <input type="password" name="hr_password" class="form-control" required placeholder="Minimum 8 chars"></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">HR Phone</label>
                            <input type="tel" name="hr_phone" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Logo</label>
                            <input type="file" name="logo" class="form-control" accept="image/*"></div>
                        <div class="col-12 d-flex gap-2 pt-2">
                            <button type="submit" class="btn btn-primary px-5"><i class="bi bi-plus-circle me-2"></i>Add Company</button>
                            <a href="/placement/admin/companies" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
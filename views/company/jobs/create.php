<!-- views/company/jobs/create.php -->
<div class="row g-4 justify-content-center">
    <div class="col-lg-9" data-aos="fade-up">
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-plus-circle me-2"></i>Post a New Job</span></div>
            <div class="chart-body p-4">
                <form method="POST" action="/placement/company/jobs/create">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?? '' ?>">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Job Title *</label>
                            <input type="text" name="job_title" class="form-control" required placeholder="e.g. Software Engineer – Backend">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Job Type *</label>
                            <select name="job_type" class="form-select">
                                <option>Full-time</option><option>Internship</option><option>Part-time</option><option>Contract</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Job Description *</label>
                            <textarea name="job_description" class="form-control" rows="5" required placeholder="Describe the role, responsibilities, and expectations..."></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Package (CTC)</label>
                            <input type="text" name="package_ctc" class="form-control" placeholder="e.g. 6 LPA">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Min Package (₹/yr)</label>
                            <input type="number" name="package_min" class="form-control" placeholder="500000">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Max Package (₹/yr)</label>
                            <input type="number" name="package_max" class="form-control" placeholder="700000">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Location</label>
                            <input type="text" name="location" class="form-control" placeholder="e.g. Chennai, Tamil Nadu">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Total Vacancies *</label>
                            <input type="number" name="total_vacancies" class="form-control" value="1" min="1" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Application Deadline *</label>
                            <input type="date" name="application_deadline" class="form-control" required min="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Required Skills <small class="text-muted">(comma separated)</small></label>
                            <input type="text" name="required_skills" class="form-control tagify" placeholder="PHP, MySQL, JavaScript...">
                        </div>

                        <div class="col-12"><hr class="opacity-10"><h6 class="text-muted small fw-bold mb-2">JOB-SPECIFIC ELIGIBILITY (overrides company defaults)</h6></div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Min CGPA</label>
                            <input type="number" step="0.1" name="job_min_cgpa" class="form-control" placeholder="6.5">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Max Arrears</label>
                            <input type="number" name="job_max_arrears" class="form-control" placeholder="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Allowed Departments <small class="text-muted">(comma separated)</small></label>
                            <input type="text" name="job_depts" class="form-control" placeholder="CSE, IT, AIDS">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured">
                                <label class="form-check-label small" for="is_featured">⭐ Mark as Featured Job</label>
                            </div>
                        </div>
                        <div class="col-12 d-flex gap-2 pt-2">
                            <button type="submit" class="btn btn-primary px-5"><i class="bi bi-send me-2"></i>Post Job</button>
                            <a href="/placement/company/jobs" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
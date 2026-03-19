<!-- views/company/jobs/edit.php -->
<?php $skills = is_array($job['required_skills'] ?? []) ? implode(', ', $job['required_skills']) : implode(', ', json_decode($job['required_skills']??'[]',true)?:[]); ?>
<div class="row g-4 justify-content-center">
    <div class="col-lg-9" data-aos="fade-up">
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-pencil me-2"></i>Edit Job: <?= htmlspecialchars($job['job_title']) ?></span></div>
            <div class="chart-body p-4">
                <form method="POST" action="/placement/company/jobs/edit/<?= $job['job_id'] ?>">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?? '' ?>">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Job Title</label>
                            <input type="text" name="job_title" class="form-control" value="<?= htmlspecialchars($job['job_title']) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Job Type</label>
                            <select name="job_type" class="form-select">
                                <?php foreach (['Full-time','Internship','Part-time','Contract'] as $t): ?>
                                    <option <?= $job['job_type']===$t?'selected':'' ?>><?=$t?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Job Description</label>
                            <textarea name="job_description" class="form-control" rows="5" required><?= htmlspecialchars($job['job_description']) ?></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Package (CTC)</label>
                            <input type="text" name="package_ctc" class="form-control" value="<?= htmlspecialchars($job['package_ctc']??'') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Location</label>
                            <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($job['location']??'') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Total Vacancies</label>
                            <input type="number" name="total_vacancies" class="form-control" value="<?= $job['total_vacancies'] ?>" min="1">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Application Deadline</label>
                            <input type="date" name="application_deadline" class="form-control" value="<?= $job['application_deadline'] ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Status</label>
                            <select name="status" class="form-select">
                                <?php foreach (['open','closed','draft'] as $st): ?>
                                    <option value="<?=$st?>" <?=$job['status']===$st?'selected':''?>><?= ucfirst($st) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Required Skills (comma separated)</label>
                            <input type="text" name="required_skills" class="form-control" value="<?= htmlspecialchars($skills) ?>">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" <?= $job['is_featured']?'checked':'' ?>>
                                <label class="form-check-label small" for="is_featured">⭐ Mark as Featured</label>
                            </div>
                        </div>
                        <div class="col-12 d-flex gap-2 pt-2">
                            <button type="submit" class="btn btn-primary px-5"><i class="bi bi-save me-2"></i>Update Job</button>
                            <a href="/placement/company/jobs" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
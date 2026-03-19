<!-- views/student/resume_builder.php -->
<div class="row g-4 justify-content-center">
    <div class="col-lg-9" data-aos="fade-up">
        <div class="chart-card mb-4" style="background:linear-gradient(135deg,rgba(37,99,235,0.15),rgba(124,58,237,0.1));border-color:rgba(37,99,235,0.3)">
            <div class="p-4 d-flex gap-4 align-items-center">
                <i class="bi bi-file-person display-4" style="color:var(--primary)"></i>
                <div>
                    <h5 class="fw-bold mb-1">AI-Assisted Resume Builder</h5>
                    <p class="text-muted mb-0 small">Build a professional ATS-friendly resume using your profile data. Download as PDF instantly.</p>
                </div>
            </div>
        </div>

        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-sliders me-2"></i>Resume Customization</span></div>
            <div class="chart-body p-4">
                <form method="POST" action="/placement/student/resume_builder/generate">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?? '' ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Template</label>
                            <div class="row g-2">
                                <?php foreach ([['modern','Modern (Recommended)'],['classic','Classic'],['minimal','Minimal']] as [$val,$lbl]): ?>
                                <div class="col-4">
                                    <label class="d-block text-center p-3 rounded" style="border:2px solid <?=$val==='modern'?'var(--primary)':'rgba(255,255,255,0.1)'?>;cursor:pointer;background:var(--bg-elevated)">
                                        <input type="radio" name="template" value="<?=$val?>" class="d-none" <?=$val==='modern'?'checked':''?>>
                                        <i class="bi bi-file-text d-block fs-4 mb-1" style="color:<?=$val==='modern'?'var(--primary)':'#94A3B8'?>"></i>
                                        <small><?=$lbl?></small>
                                    </label>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Sections to Include</label>
                            <?php foreach ([['objective','Career Objective'],['skills','Skills'],['projects','Projects'],['certifications','Certifications'],['education','Education']] as [$key,$lbl]): ?>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="sections[]" value="<?=$key?>" id="sec_<?=$key?>" checked>
                                <label class="form-check-label small" for="sec_<?=$key?>"><?=$lbl?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Career Objective (optional override)</label>
                            <textarea name="objective" class="form-control" rows="3" placeholder="Write a custom career objective or leave blank to auto-generate..."></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary px-5"><i class="bi bi-download me-2"></i>Generate & Download PDF</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Previous versions -->
        <?php if (!empty($resumeVersions)): ?>
        <div class="chart-card mt-4">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-clock-history me-2"></i>Previous Versions</span></div>
            <div class="chart-body p-3">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead><tr><th>Version</th><th>Uploaded</th><th>Current</th><th>Download</th></tr></thead>
                        <tbody>
                        <?php foreach ($resumeVersions as $rv): ?>
                            <tr>
                                <td>v<?= $rv['version_number'] ?></td>
                                <td><small class="text-muted"><?= date('d M Y H:i', strtotime($rv['uploaded_at'])) ?></small></td>
                                <td><?php if ($rv['is_current']): ?><span class="badge bg-success">Current</span><?php endif; ?></td>
                                <td><a href="/placement/<?= htmlspecialchars($rv['resume_path']) ?>" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-download"></i></a></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<!-- views/student/resume_analyser.php -->
<div class="row g-4 justify-content-center">
    <div class="col-lg-8" data-aos="fade-up">
        <div class="chart-card mb-4" style="background:linear-gradient(135deg,rgba(16,185,129,0.15),rgba(37,99,235,0.1));border-color:rgba(16,185,129,0.3)">
            <div class="p-4 d-flex gap-4 align-items-center">
                <i class="bi bi-search display-4 text-success"></i>
                <div>
                    <h5 class="fw-bold mb-1">AI Resume Analyser</h5>
                    <p class="text-muted mb-0 small">Upload your resume to get an ATS compatibility score, keyword feedback, and improvement suggestions.</p>
                </div>
            </div>
        </div>

        <div class="chart-card mb-4">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-upload me-2"></i>Upload Resume for Analysis</span></div>
            <div class="chart-body p-4">
                <form method="POST" action="/placement/student/resume_analyser/analyze" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?? '' ?>">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Resume (PDF only, max 5MB)</label>
                        <div class="border-2 border-dashed rounded p-4 text-center" style="border:2px dashed rgba(255,255,255,0.15);cursor:pointer" onclick="document.getElementById('resumeFile').click()">
                            <i class="bi bi-cloud-upload display-6 d-block mb-2 text-muted"></i>
                            <p class="text-muted small mb-1">Drop PDF here or click to upload</p>
                            <input type="file" name="resume" id="resumeFile" accept=".pdf" class="d-none" onchange="document.getElementById('fileName').textContent=this.files[0]?.name">
                            <div class="badge bg-primary mt-1" id="fileName">No file selected</div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Target Job Description (optional — improves accuracy)</label>
                        <textarea name="job_description" class="form-control" rows="4" placeholder="Paste the job description here to check keyword match..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-success px-5"><i class="bi bi-search me-2"></i>Analyse Resume</button>
                </form>
            </div>
        </div>

        <!-- Analysis results (shown after submission) -->
        <?php if (!empty($analysis)): ?>
        <div class="chart-card" data-aos="fade-up">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-graph-up me-2"></i>Analysis Results</span></div>
            <div class="chart-body p-4">
                <div class="row g-4">
                    <!-- ATS Score ring -->
                    <div class="col-md-4 text-center">
                        <?php $score = $analysis['ats_score'] ?? 0;
                              $sc = $score >= 80 ? '#10B981' : ($score >= 60 ? '#F59E0B' : '#EF4444'); ?>
                        <div style="position:relative;width:120px;height:120px;margin:0 auto">
                            <svg viewBox="0 0 36 36" style="width:120px;height:120px;transform:rotate(-90deg)">
                                <circle cx="18" cy="18" r="15" fill="none" stroke="rgba(148,163,184,0.1)" stroke-width="2.5"/>
                                <circle cx="18" cy="18" r="15" fill="none" stroke="<?=$sc?>" stroke-width="2.5" stroke-dasharray="<?= round($score/100*94.2,1) ?> 94.2"/>
                            </svg>
                            <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);font-size:1.4rem;font-weight:700;color:<?=$sc?>"><?=$score?>%</div>
                        </div>
                        <div class="fw-bold mt-2">ATS Score</div>
                    </div>
                    <div class="col-md-8">
                        <h6 class="fw-bold mb-3">Suggestions</h6>
                        <?php foreach (($analysis['suggestions'] ?? []) as $sug): ?>
                            <div class="d-flex gap-2 mb-2 small"><i class="bi bi-exclamation-triangle-fill text-warning mt-1 flex-shrink-0"></i><span><?= htmlspecialchars($sug) ?></span></div>
                        <?php endforeach; ?>
                        <?php if (!empty($analysis['missing_keywords'])): ?>
                            <div class="mt-3"><h6 class="small fw-bold">Missing Keywords</h6>
                                <?php foreach ($analysis['missing_keywords'] as $kw): ?>
                                    <span class="badge bg-danger me-1 mb-1"><?= htmlspecialchars($kw) ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
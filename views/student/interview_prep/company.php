<?php // views/student/interview_prep/company.php ?>
<?php $companyName = htmlspecialchars($_GET['company'] ?? $company['name'] ?? ''); ?>
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card p-4 mb-3" style="background:linear-gradient(135deg,rgba(37,99,235,0.12),rgba(124,58,237,0.08));border-color:rgba(37,99,235,0.3)">
            <h5 class="fw-bold mb-1"><i class="bi bi-building me-2"></i><?= $companyName ?: 'Company' ?> Interview Guide</h5>
            <p class="text-muted small mb-0">Company-specific tips, frequently asked questions, and past student experiences</p>
        </div>
    </div>

    <!-- Company FAQ -->
    <div class="col-md-7" data-aos="fade-up">
        <div class="chart-card mb-4">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-question-circle me-2"></i>Frequently Asked Questions</span></div>
            <div class="chart-body p-4">
                <?php if (!empty($faqs)): ?>
                    <div class="accordion" id="faqAccordion">
                    <?php foreach ($faqs as $i => $faq): ?>
                        <div class="accordion-item mb-2" style="background:var(--bg-elevated);border:1px solid rgba(255,255,255,0.07);border-radius:10px">
                            <h2 class="accordion-header">
                                <button class="accordion-button <?= $i>0?'collapsed':'' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?=$i?>" style="background:var(--bg-elevated);color:var(--text-primary)">
                                    <?= htmlspecialchars($faq['question']) ?>
                                </button>
                            </h2>
                            <div id="faq<?=$i?>" class="accordion-collapse collapse <?= $i===0?'show':'' ?>" data-bs-parent="#faqAccordion">
                                <div class="accordion-body small text-muted"><?= htmlspecialchars($faq['answer']) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted small text-center py-4"><i class="bi bi-question-lg display-6 d-block mb-2 opacity-25"></i>No FAQs available for this company yet.<br>Be the first to share after your interview!</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Experiences -->
    <div class="col-md-5" data-aos="fade-up" data-aos-delay="100">
        <div class="chart-card mb-4 h-100">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-chat-quote me-2"></i>Student Experiences</span></div>
            <div class="chart-body p-3">
                <?php foreach ($experiences??[] as $exp):
                    $dc=['Easy'=>'success','Medium'=>'warning','Hard'=>'danger'][$exp['difficulty_level']??'Medium']??'warning';
                ?>
                <div class="mb-3 pb-3" style="border-bottom:1px solid rgba(255,255,255,0.07)">
                    <div class="d-flex justify-content-between mb-1">
                        <strong class="small"><?= htmlspecialchars($exp['shared_by_name']??'Anonymous') ?></strong>
                        <span class="badge bg-<?=$dc?>"><?= $exp['difficulty_level']??'' ?></span>
                    </div>
                    <div class="small text-muted mb-1"><?= htmlspecialchars($exp['job_role']??'') ?> · <?= $exp['year_of_experience']??'' ?></div>
                    <p class="small mb-1"><?= htmlspecialchars(substr($exp['tips']??'',0,160)) ?><?= strlen($exp['tips']??'')>160?'...':'' ?></p>
                    <?php $sc=['Selected'=>'success','Rejected'=>'danger','Pending'=>'secondary'][$exp['outcome']??'']??'secondary'; ?>
                    <span class="badge bg-<?=$sc?>"><?= $exp['outcome']??'' ?></span>
                </div>
                <?php endforeach; ?>
                <?php if (empty($experiences)): ?><p class="text-muted small text-center py-3">No experiences shared yet.</p><?php endif; ?>

                <!-- Share experience form -->
                <div class="border-top pt-3" style="border-color:rgba(255,255,255,0.07)!important">
                    <h6 class="small fw-bold mb-2">Share Your Experience</h6>
                    <form method="POST" action="/placement/student/interview_prep/share">
                        <input type="hidden" name="csrf_token" value="<?=$csrf??''?>">
                        <input type="hidden" name="company_name" value="<?= htmlspecialchars($company['name']??'') ?>">
                        <textarea name="tips" class="form-control mb-2" rows="3" placeholder="Share interview questions, tips, and your experience..." required></textarea>
                        <select name="difficulty_level" class="form-select mb-2 form-select-sm">
                            <option>Easy</option><option selected>Medium</option><option>Hard</option>
                        </select>
                        <button class="btn btn-primary btn-sm w-100"><i class="bi bi-send me-1"></i>Share</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
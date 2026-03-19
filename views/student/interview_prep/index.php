<!-- views/student/interview_prep/index.php -->
<div class="row g-4">
    <!-- Tips section -->
    <div class="col-md-8" data-aos="fade-up">
        <div class="chart-card mb-4">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-lightbulb me-2"></i>Interview Preparation Guide</span></div>
            <div class="chart-body p-4">
                <div class="accordion" id="prepAccordion">
                <?php
                $sections = [
                    ['Technical Round', 'bi bi-code-slash', '#2563EB', [
                        'Revise Data Structures: Arrays, Linked Lists, Trees, Graphs, Heaps, Tries',
                        'Practice Sorting & Searching algorithms (QuickSort, MergeSort, Binary Search)',
                        'Solve 50+ LeetCode problems (Easy + Medium) before the interview',
                        'Revise core CS subjects: DBMS, OS, CN, OOPs',
                        'Be ready to explain time complexity (Big-O notation)',
                        'Review your resume projects in depth — expect detailed questions on them',
                    ]],
                    ['HR Round', 'bi bi-person-check', '#10B981', [
                        'Prepare a strong 2-minute self-introduction (Who you are, what you study, why this company)',
                        '"Tell me about yourself" — keep it professional and relevant',
                        'Research the company: products, mission, recent news, tech stack',
                        'Prepare answers for: strengths/weaknesses, conflict situations, leadership examples',
                        'Know your WHY — why this role, why this company',
                        'Have smart questions ready to ask the interviewer at the end',
                    ]],
                    ['Aptitude Round', 'bi bi-calculator', '#F59E0B', [
                        'Practice quantitative: percentages, profit/loss, time-work, numbers series',
                        'Logical reasoning: coding-decoding, blood relations, seating arrangements',
                        'Verbal ability: reading comprehension, grammar, vocabulary',
                        'Attempt timed mock tests on IndiaBix, PrepInsta, or Testbook',
                        'Aim for speed — aptitude tests are time-bounded',
                    ]],
                    ['Group Discussion', 'bi bi-people', '#7C3AED', [
                        'Keep your points clear, concise, and evidence-backed',
                        'Listen actively — good GDs are conversations, not debates',
                        'Initiate if you can, but only with a strong point',
                        'Use phrases like "Building on what X said..." to show collaboration',
                        'Avoid interrupting — wait for a natural pause',
                        'Summarize the discussion if given the opportunity',
                    ]],
                ];
                foreach ($sections as $i => [$title, $icon, $color, $tips]): ?>
                <div class="accordion-item" style="background:var(--bg-elevated);border:1px solid rgba(255,255,255,0.07);border-radius:12px;margin-bottom:.5rem">
                    <h2 class="accordion-header">
                        <button class="accordion-button <?= $i>0?'collapsed':'' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#prep<?=$i?>" style="background:var(--bg-elevated);color:var(--text-primary);border-radius:12px">
                            <i class="<?=$icon?> me-2" style="color:<?=$color?>"></i><?=$title?>
                        </button>
                    </h2>
                    <div id="prep<?=$i?>" class="accordion-collapse collapse <?= $i===0?'show':'' ?>" data-bs-parent="#prepAccordion">
                        <div class="accordion-body">
                            <ul class="list-unstyled mb-0">
                            <?php foreach ($tips as $tip): ?>
                                <li class="d-flex gap-2 mb-2 small"><i class="bi bi-check-circle-fill text-success mt-1 flex-shrink-0"></i><span><?=$tip?></span></li>
                            <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Company experiences + resources -->
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
        <!-- Quick Resources -->
        <div class="chart-card mb-4">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-link-45deg me-2"></i>Quick Resources</span></div>
            <div class="chart-body p-3">
                <?php
                $resources = [
                    ['LeetCode Practice','https://leetcode.com','bi bi-code-slash','#F59E0B'],
                    ['GeeksforGeeks DSA','https://geeksforgeeks.org','bi bi-book','#10B981'],
                    ['IndiaBix Aptitude','https://indiabix.com','bi bi-calculator','#7C3AED'],
                    ['Glassdoor Reviews','https://glassdoor.com','bi bi-star','#2563EB'],
                    ['Resume Builder Tips','https://novoresume.com','bi bi-file-person','#EC4899'],
                ];
                foreach ($resources as [$name,$url,$icon,$color]): ?>
                <a href="<?=$url?>" target="_blank" class="d-flex align-items-center gap-3 p-2 rounded mb-2 text-decoration-none" style="background:rgba(0,0,0,0.2);transition:.15s" onmouseover="this.style.background='rgba(37,99,235,0.1)'" onmouseout="this.style.background='rgba(0,0,0,0.2)'">
                    <i class="<?=$icon?> fs-5" style="color:<?=$color?>"></i>
                    <span class="small"><?=$name?></span>
                    <i class="bi bi-arrow-up-right ms-auto text-muted small"></i>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Interview Experiences -->
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-chat-quote me-2"></i>Interview Experiences</span></div>
            <div class="chart-body p-3">
                <?php foreach (array_slice($experiences??[], 0, 5) as $exp): ?>
                    <div class="mb-3 pb-3" style="border-bottom:1px solid rgba(255,255,255,0.07)">
                        <div class="d-flex justify-content-between mb-1">
                            <strong class="small"><?= htmlspecialchars($exp['company_name']??'') ?></strong>
                            <?php $dc=['Easy'=>'success','Medium'=>'warning','Hard'=>'danger','Very Hard'=>'danger'][$exp['difficulty_level']]??'secondary'; ?>
                            <span class="badge bg-<?=$dc?>"><?=$exp['difficulty_level']??''?></span>
                        </div>
                        <div class="small text-muted"><?= htmlspecialchars($exp['job_role']??'') ?></div>
                        <div class="small mt-1" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden"><?= htmlspecialchars($exp['tips']??'') ?></div>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($experiences)): ?><p class="text-muted small text-center py-3">No interview experiences shared yet.</p><?php endif; ?>
            </div>
        </div>
    </div>
</div>
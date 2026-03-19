<!-- views/student/assessments/index.php -->
<div class="row g-4">
    <!-- XP summary -->
    <div class="col-12" data-aos="fade-up">
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="kpi-card" style="--kpi-color:#7C3AED"><div class="kpi-icon"><i class="bi bi-star-fill"></i></div><div class="kpi-value"><?= $student['total_xp'] ?? 0 ?></div><div class="kpi-label">Total XP</div></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="kpi-card" style="--kpi-color:#F59E0B"><div class="kpi-icon"><i class="bi bi-clipboard-check-fill"></i></div><div class="kpi-value"><?= count($attempts??[]) ?></div><div class="kpi-label">Tests Taken</div></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="kpi-card" style="--kpi-color:#10B981"><div class="kpi-icon"><i class="bi bi-graph-up-arrow"></i></div><div class="kpi-value"><?= !empty($attempts) ? round(array_sum(array_column($attempts,'score'))/count($attempts)) : 0 ?>%</div><div class="kpi-label">Avg Score</div></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="kpi-card" style="--kpi-color:#2563EB"><div class="kpi-icon"><i class="bi bi-trophy-fill"></i></div><div class="kpi-value"><?= htmlspecialchars($student['level_name']??'Fresher') ?></div><div class="kpi-label">Level</div></div>
            </div>
        </div>
    </div>

    <!-- Available tests -->
    <div class="col-md-7" data-aos="fade-up" data-aos-delay="100">
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-lightning-charge me-2"></i>Available Skill Tests</span></div>
            <div class="chart-body p-4">
                <div class="row g-3">
                <?php
                $testCategories = [
                    ['name'=>'PHP',       'icon'=>'filetype-php',    'color'=>'#7B68EE', 'desc'=>'PHP fundamentals, OOP, frameworks'],
                    ['name'=>'Python',    'icon'=>'filetype-py',     'color'=>'#3B82F6', 'desc'=>'Core Python, data structures, libraries'],
                    ['name'=>'Java',      'icon'=>'cup-hot',         'color'=>'#F59E0B', 'desc'=>'Java OOP, collections, Spring basics'],
                    ['name'=>'SQL',       'icon'=>'database',        'color'=>'#10B981', 'desc'=>'Joins, aggregation, query optimization'],
                    ['name'=>'JavaScript','icon'=>'filetype-js',     'color'=>'#EAB308', 'desc'=>'ES6+, DOM, async patterns'],
                    ['name'=>'Aptitude',  'icon'=>'calculator',      'color'=>'#EC4899', 'desc'=>'Quantitative, logical reasoning, verbal'],
                ];
                $takenByCategory = [];
                foreach ($attempts ?? [] as $a) {
                    $takenByCategory[$a['skill_name']] = max($takenByCategory[$a['skill_name']] ?? 0, (int)$a['score']);
                }
                foreach ($testCategories as $tc):
                    $bestScore = $takenByCategory[$tc['name']] ?? null;
                ?>
                    <div class="col-12">
                        <div class="d-flex align-items-center justify-content-between p-3 rounded" style="background:var(--bg-elevated);border:1px solid rgba(255,255,255,0.07)">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:<?= $tc['color'] ?>22;color:<?= $tc['color'] ?>">
                                    <i class="bi bi-<?= $tc['icon'] ?>"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold small"><?= $tc['name'] ?></div>
                                    <div class="text-muted" style="font-size:.72rem"><?= $tc['desc'] ?></div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <?php if ($bestScore !== null): ?>
                                    <span class="badge bg-<?= $bestScore>=80?'success':($bestScore>=60?'warning':'danger') ?>"><?= $bestScore ?>%</span>
                                <?php endif; ?>
                                <a href="/placement/student/assessments/take?category=<?= urlencode($tc['name']) ?>" class="btn btn-primary btn-sm">
                                    <?= $bestScore !== null ? 'Retake' : 'Start Test' ?>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent attempts -->
    <div class="col-md-5" data-aos="fade-up" data-aos-delay="150">
        <div class="chart-card h-100">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-clock-history me-2"></i>Recent Results</span></div>
            <div class="chart-body p-3">
                <?php if (empty($attempts)): ?>
                    <div class="text-center py-5 text-muted"><i class="bi bi-clipboard-x display-6 d-block mb-2 opacity-25"></i><small>No tests taken yet. Start your first test!</small></div>
                <?php endif; ?>
                <?php foreach (array_slice($attempts??[], 0, 8) as $att): ?>
                    <div class="d-flex align-items-center justify-content-between py-2" style="border-bottom:1px solid rgba(255,255,255,0.06)">
                        <div>
                            <div class="small fw-semibold"><?= htmlspecialchars($att['skill_name']) ?></div>
                            <div class="text-muted" style="font-size:.7rem"><?= date('d M Y', strtotime($att['test_date'])) ?></div>
                        </div>
                        <div class="text-end">
                            <?php $pct = $att['total_questions'] ? round($att['correct_answers']/$att['total_questions']*100) : 0; ?>
                            <span class="badge bg-<?= $pct>=80?'success':($pct>=60?'warning':'danger') ?>"><?= $pct ?>%</span>
                            <div class="text-muted" style="font-size:.7rem"><?= $att['correct_answers'] ?>/<?= $att['total_questions'] ?> correct</div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
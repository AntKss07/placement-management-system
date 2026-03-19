<!-- views/officer/dashboard.php -->
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="kpi-card" style="--kpi-color:#2563EB"><div class="kpi-icon"><i class="bi bi-mortarboard-fill"></i></div>
                <div class="kpi-value"><?= $stats['total_students']??0 ?></div><div class="kpi-label">Total Students</div></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="kpi-card" style="--kpi-color:#10B981"><div class="kpi-icon"><i class="bi bi-trophy-fill"></i></div>
                <div class="kpi-value"><?= $stats['placed']??0 ?></div><div class="kpi-label">Placed</div></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="kpi-card" style="--kpi-color:#F59E0B"><div class="kpi-icon"><i class="bi bi-briefcase-fill"></i></div>
                <div class="kpi-value"><?= $stats['open_jobs']??0 ?></div><div class="kpi-label">Active Jobs</div></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="kpi-card" style="--kpi-color:#7C3AED"><div class="kpi-icon"><i class="bi bi-building-fill"></i></div>
                <div class="kpi-value"><?= $stats['companies']??0 ?></div><div class="kpi-label">Companies</div></div>
            </div>
        </div>
    </div>

    <!-- Quick announcements -->
    <div class="col-md-6" data-aos="fade-up">
        <div class="chart-card h-100">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-megaphone me-2"></i>Recent Announcements</span></div>
            <div class="chart-body p-3">
                <?php foreach (array_slice($announcements??[], 0, 5) as $ann):
                    $pc=['urgent'=>'danger','high'=>'warning','normal'=>'primary','low'=>'secondary'][$ann['priority']]??'secondary';
                ?>
                <div class="mb-3 pb-3" style="border-bottom:1px solid rgba(255,255,255,0.07)">
                    <div class="d-flex justify-content-between mb-1">
                        <strong class="small"><?= htmlspecialchars($ann['title']) ?></strong>
                        <span class="badge bg-<?=$pc?>"><?= ucfirst($ann['priority']) ?></span>
                    </div>
                    <p class="small text-muted mb-0"><?= htmlspecialchars(substr($ann['content'],0,100)) ?>...</p>
                </div>
                <?php endforeach; ?>
                <?php if (empty($announcements)): ?><p class="text-muted small text-center py-3">No announcements.</p><?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Unplaced students -->
    <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="chart-card h-100">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-person-dash me-2"></i>Unplaced Students</span></div>
            <div class="table-responsive" style="max-height:300px;overflow-y:auto">
                <table class="table table-sm table-hover mb-0">
                    <thead><tr><th>Name</th><th>Dept</th><th>CGPA</th><th>Applications</th></tr></thead>
                    <tbody>
                    <?php foreach (array_slice($unplacedStudents??[], 0, 15) as $stu): ?>
                        <tr>
                            <td class="small"><?= htmlspecialchars($stu['name']) ?></td>
                            <td><span class="badge bg-primary"><?=$stu['department']?></span></td>
                            <td class="fw-bold small"><?= number_format($stu['cgpa'],2) ?></td>
                            <td class="text-center"><?= $stu['app_count']??0 ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
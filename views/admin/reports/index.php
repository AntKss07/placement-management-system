<!-- views/admin/reports/index.php -->
<div class="row g-4">
    <!-- Summary cards -->
    <div class="col-12" data-aos="fade-up">
        <div class="row g-3">
            <?php
            $cards = [
                ['label'=>'Total Students','val'=>$summary['total_students']??0,'icon'=>'mortarboard','color'=>'#2563EB'],
                ['label'=>'Placed','val'=>$summary['placed']??0,'icon'=>'trophy','color'=>'#10B981'],
                ['label'=>'Placement Rate','val'=>($summary['placement_rate']??0).'%','icon'=>'percent','color'=>'#F59E0B'],
                ['label'=>'Total Offers','val'=>$summary['total_offers']??0,'icon'=>'envelope-open','color'=>'#7C3AED'],
            ];
            foreach ($cards as $card): ?>
            <div class="col-6 col-md-3">
                <div class="kpi-card" style="--kpi-color:<?= $card['color'] ?>">
                    <div class="kpi-icon"><i class="bi bi-<?= $card['icon'] ?>-fill"></i></div>
                    <div class="kpi-value"><?= $card['val'] ?></div>
                    <div class="kpi-label"><?= $card['label'] ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Export buttons -->
    <div class="col-12" data-aos="fade-up" data-aos-delay="100">
        <div class="chart-card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-download me-2"></i>Export Reports</h6>
            <div class="d-flex gap-3 flex-wrap">
                <a href="/placement/admin/reports/export?type=placements&format=pdf" class="btn btn-danger"><i class="bi bi-file-pdf me-2"></i>Placements PDF</a>
                <a href="/placement/admin/reports/export?type=placements&format=excel" class="btn btn-success"><i class="bi bi-file-excel me-2"></i>Placements Excel</a>
                <a href="/placement/admin/reports/export?type=students&format=excel" class="btn btn-info"><i class="bi bi-file-excel me-2"></i>Students Excel</a>
                <a href="/placement/admin/reports/export?type=companies&format=excel" class="btn btn-warning text-dark"><i class="bi bi-file-excel me-2"></i>Companies Excel</a>
            </div>
        </div>
    </div>

    <!-- Dept-wise placement chart -->
    <div class="col-md-6" data-aos="fade-up" data-aos-delay="150">
        <div class="chart-card h-100">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-bar-chart me-2"></i>Dept-wise Placements</span></div>
            <div class="chart-body"><canvas id="deptChart"></canvas></div>
        </div>
    </div>

    <!-- Placed students table -->
    <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="chart-card h-100">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-people me-2"></i>Placed Students</span></div>
            <div class="table-responsive" style="max-height:320px;overflow-y:auto">
                <table class="table table-sm table-hover mb-0">
                    <thead><tr><th>Student</th><th>Company</th><th>Package</th></tr></thead>
                    <tbody>
                    <?php foreach (($placements ?? []) as $p): ?>
                        <tr>
                            <td class="small"><?= htmlspecialchars($p['student_name'] ?? '') ?></td>
                            <td class="small"><?= htmlspecialchars($p['company_name'] ?? '') ?></td>
                            <td class="text-success fw-bold small">₹<?= number_format((float)($p['package'] ?? 0)/100000, 1) ?>L</td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($placements)): ?><tr><td colspan="3" class="text-center text-muted py-3">No placements yet.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
const dLabels = <?= json_encode(array_column($deptStats??[], 'department')) ?>;
const dData   = <?= json_encode(array_column($deptStats??[], 'placed')) ?>;
new Chart(document.getElementById('deptChart'), {
    type:'bar',
    data:{ labels:dLabels, datasets:[{ label:'Placed', data:dData, backgroundColor:'rgba(37,99,235,0.7)', borderColor:'#2563EB', borderWidth:2, borderRadius:8 }] },
    options:{ responsive:true, plugins:{legend:{display:false}}, scales:{ y:{beginAtZero:true,ticks:{color:'#94A3B8'},grid:{color:'rgba(148,163,184,0.1)'}}, x:{ticks:{color:'#94A3B8'},grid:{display:false}} } }
});
</script>
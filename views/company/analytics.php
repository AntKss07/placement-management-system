<!-- views/company/analytics.php -->
<div class="row g-4">
    <!-- Charts -->
    <div class="col-md-6" data-aos="fade-up">
        <div class="chart-card h-100">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-pie-chart me-2"></i>Applications by Status</span></div>
            <div class="chart-body text-center" style="padding:1rem">
                <?php if (empty($appsByStatus)): ?>
                    <p class="text-muted py-5 small">No applications yet.</p>
                <?php else: ?>
                    <canvas id="statusChart" style="max-height:260px"></canvas>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="chart-card h-100">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-bar-chart me-2"></i>Applications by Job</span></div>
            <div class="chart-body text-center" style="padding:1rem">
                <?php if (empty($appsByJob)): ?>
                    <p class="text-muted py-5 small">No job data available.</p>
                <?php else: ?>
                    <canvas id="jobChart"></canvas>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-12" data-aos="fade-up" data-aos-delay="150">
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-graph-up me-2"></i>Monthly Applications (Last 6 Months)</span></div>
            <div class="chart-body text-center" style="padding:1rem">
                <?php if (empty($monthly)): ?>
                    <p class="text-muted py-5 small">No monthly data available.</p>
                <?php else: ?>
                    <div style="height:200px"><canvas id="lineChart"></canvas></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script>
const palette = ['#94A3B8','#06B6D4','#2563EB','#F59E0B','#10B981','#EF4444','#7C3AED'];
<?php if (!empty($appsByStatus)): ?>
new Chart(document.getElementById('statusChart'), {
    type:'doughnut',
    data:{ labels:<?= json_encode(array_column($appsByStatus,'application_status')) ?>, datasets:[{data:<?= json_encode(array_column($appsByStatus,'cnt')) ?>,backgroundColor:palette,borderColor:'#1E293B',borderWidth:2}] },
    options:{ cutout:'60%', plugins:{ legend:{ position:'bottom', labels:{ color:'#94A3B8', boxWidth:12, padding:8 } } } }
});
<?php endif; ?>
<?php if (!empty($appsByJob)): ?>
new Chart(document.getElementById('jobChart'), {
    type:'bar',
    data:{ labels:<?= json_encode(array_column($appsByJob,'job_title')) ?>, datasets:[{label:'Applications', data:<?= json_encode(array_column($appsByJob,'cnt')) ?>, backgroundColor:'rgba(37,99,235,0.7)', borderColor:'#2563EB', borderWidth:2, borderRadius:8}] },
    options:{ responsive:true, plugins:{legend:{display:false}}, scales:{ y:{beginAtZero:true,ticks:{color:'#94A3B8'},grid:{color:'rgba(148,163,184,0.1)'}}, x:{ticks:{color:'#94A3B8', maxRotation:30},grid:{display:false}} } }
});
<?php endif; ?>
<?php if (!empty($monthly)): ?>
new Chart(document.getElementById('lineChart'), {
    type:'line',
    data:{ labels:<?= json_encode(array_column($monthly,'mon')) ?>, datasets:[{label:'Applications',data:<?= json_encode(array_column($monthly,'cnt')) ?>,borderColor:'#2563EB',backgroundColor:'rgba(37,99,235,0.15)',tension:.4,fill:true,pointBackgroundColor:'#2563EB'}] },
    options:{ responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false}}, scales:{ y:{beginAtZero:true,ticks:{color:'#94A3B8'},grid:{color:'rgba(148,163,184,0.1)'}}, x:{ticks:{color:'#94A3B8'},grid:{display:false}} } }
});
<?php endif; ?>
</script>
<!-- views/mentor/dashboard.php -->
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="kpi-card" style="--kpi-color:#2563EB"><div class="kpi-icon"><i class="bi bi-people-fill"></i></div>
                <div class="kpi-value"><?= $stats['mentees']??0 ?></div><div class="kpi-label">Mentees</div></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="kpi-card" style="--kpi-color:#10B981"><div class="kpi-icon"><i class="bi bi-calendar2-check-fill"></i></div>
                <div class="kpi-value"><?= $stats['sessions_done']??0 ?></div><div class="kpi-label">Sessions Done</div></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="kpi-card" style="--kpi-color:#F59E0B"><div class="kpi-icon"><i class="bi bi-star-fill"></i></div>
                <div class="kpi-value"><?= number_format($stats['avg_rating']??0, 1) ?></div><div class="kpi-label">Avg Rating</div></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="kpi-card" style="--kpi-color:#7C3AED"><div class="kpi-icon"><i class="bi bi-hourglass-split"></i></div>
                <div class="kpi-value"><?= $stats['pending_requests']??0 ?></div><div class="kpi-label">Pending Requests</div></div>
            </div>
        </div>
    </div>

    <!-- Upcoming sessions -->
    <div class="col-md-6" data-aos="fade-up">
        <div class="chart-card h-100">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-calendar2 me-2"></i>Upcoming Sessions</span></div>
            <div class="chart-body p-3">
                <?php foreach (array_slice($upcomingSessions??[], 0, 5) as $sess):
                    $tc=['career_guidance'=>'info','mock_interview'=>'warning','resume_review'=>'primary','technical'=>'danger','soft_skills'=>'success'][$sess['session_type']]??'secondary';
                ?>
                <div class="d-flex align-items-center gap-3 mb-3 pb-3" style="border-bottom:1px solid rgba(255,255,255,0.07)">
                    <div class="text-center" style="min-width:50px">
                        <div class="fw-bold" style="color:var(--primary)"><?= date('d', strtotime($sess['scheduled_at'])) ?></div>
                        <div class="text-muted small"><?= date('M', strtotime($sess['scheduled_at'])) ?></div>
                    </div>
                    <div class="flex-grow-1">
                        <div class="small fw-semibold"><?= htmlspecialchars($sess['student_name']??'') ?></div>
                        <span class="badge bg-<?=$tc?> small"><?= str_replace('_',' ',ucfirst($sess['session_type'])) ?></span>
                    </div>
                    <div class="text-muted small"><?= date('g:i A', strtotime($sess['scheduled_at'])) ?></div>
                </div>
                <?php endforeach; ?>
                <?php if (empty($upcomingSessions)): ?><p class="text-muted small text-center py-3">No upcoming sessions.</p><?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Connections -->
    <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="chart-card h-100">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-people me-2"></i>My Mentees</span></div>
            <div class="chart-body p-3">
                <?php foreach (array_slice($connections??[], 0, 6) as $conn): ?>
                <div class="d-flex align-items-center gap-2 mb-2 pb-2" style="border-bottom:1px solid rgba(255,255,255,0.07)">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:var(--primary);flex-shrink:0;font-weight:700">
                        <?= strtoupper(substr($conn['student_name']??'?',0,1)) ?>
                    </div>
                    <div class="flex-grow-1">
                        <div class="small fw-semibold"><?= htmlspecialchars($conn['student_name']??'') ?></div>
                        <div class="text-muted" style="font-size:.7rem"><?= $conn['department']??'' ?></div>
                    </div>
                    <span class="badge bg-<?= $conn['connection_status']==='connected'?'success':'warning' ?>"><?= $conn['connection_status'] ?></span>
                </div>
                <?php endforeach; ?>
                <?php if (empty($connections)): ?><p class="text-muted small text-center py-3">No mentees connected yet.</p><?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php // views/mentor/sessions.php ?>
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-camera-video me-2"></i>My Sessions</span></div>
            <div class="table-responsive">
                <table class="table table-hover datatable mb-0">
                    <thead><tr><th>Student</th><th>Type</th><th>Scheduled</th><th>Duration</th><th>Status</th><th>Rating</th></tr></thead>
                    <tbody>
                    <?php foreach ($sessions??[] as $s):
                        $tc=['career_guidance'=>'info','mock_interview'=>'warning','resume_review'=>'primary','technical'=>'danger','soft_skills'=>'success'][$s['session_type']]??'secondary';
                        $sc=['scheduled'=>'warning','completed'=>'success','cancelled'=>'danger','no_show'=>'secondary'][$s['status']]??'secondary';
                    ?><tr>
                        <td class="fw-semibold small"><?= htmlspecialchars($s['student_name']??'') ?></td>
                        <td><span class="badge bg-<?=$tc?>"><?= str_replace('_',' ',ucfirst($s['session_type'])) ?></span></td>
                        <td><small><?= date('d M Y H:i', strtotime($s['scheduled_at'])) ?></small></td>
                        <td><?= $s['duration_minutes']??'60' ?> min</td>
                        <td><span class="badge bg-<?=$sc?>"><?= ucfirst($s['status']) ?></span></td>
                        <td><?php if (!empty($s['rating'])): ?><?= str_repeat('⭐', (int)$s['rating']) ?><?php else: ?>—<?php endif; ?></td>
                    </tr><?php endforeach; ?>
                    <?php if (empty($sessions)): ?><tr><td colspan="6" class="text-center text-muted py-5">No sessions yet.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
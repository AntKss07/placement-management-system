<?php // views/expert/reviews.php ?>
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-clipboard-check me-2"></i>Project Reviews</span></div>
            <div class="table-responsive"><table class="table table-hover datatable mb-0">
                <thead><tr><th>Student</th><th>Project</th><th>Tech Stack</th><th>Rating</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                <?php foreach ($reviews??[] as $r):
                    $sc=['pending'=>'warning','reviewed'=>'success','in_progress'=>'info'][$r['review_status']??'pending']??'warning';
                ?><tr>
                    <td class="small fw-semibold"><?= htmlspecialchars($r['student_name']??'') ?></td>
                    <td class="small"><?= htmlspecialchars($r['project_title']??'') ?></td>
                    <td class="small text-muted"><?= htmlspecialchars($r['tech_stack']??'') ?></td>
                    <td><?= !empty($r['rating']) ? str_repeat('⭐',(int)$r['rating']) : '—' ?></td>
                    <td><span class="badge bg-<?=$sc?>"><?= ucfirst($r['review_status']??'pending') ?></span></td>
                    <td><a href="/placement/expert/reviews/submit/<?= $r['review_id'] ?>" class="btn btn-sm btn-primary">Review</a></td>
                </tr><?php endforeach; ?>
                <?php if (empty($reviews)): ?><tr><td colspan="6" class="text-center text-muted py-5">No projects to review.</td></tr><?php endif; ?>
                </tbody>
            </table></div>
        </div>
    </div>
</div>
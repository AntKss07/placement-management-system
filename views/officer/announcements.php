<?php // views/officer/announcements.php ?>
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card mb-4">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-megaphone me-2"></i>Post Announcement</span></div>
            <div class="chart-body p-4">
                <form method="POST" action="/placement/officer/announcements/create">
                    <input type="hidden" name="csrf_token" value="<?= $csrf??'' ?>">
                    <div class="row g-3">
                        <div class="col-md-8"><label class="form-label small fw-semibold">Title *</label><input type="text" name="title" class="form-control" required placeholder="e.g. Dream company drive next week!"></div>
                        <div class="col-md-2"><label class="form-label small fw-semibold">Priority</label>
                            <select name="priority" class="form-select">
                                <option value="normal">Normal</option><option value="high">High</option><option value="urgent">Urgent</option>
                            </select>
                        </div>
                        <div class="col-md-2"><label class="form-label small fw-semibold">Target</label>
                            <select name="target_role" class="form-select">
                                <option value="all">All</option><option value="student">Students</option><option value="company">Companies</option>
                            </select>
                        </div>
                        <div class="col-12"><label class="form-label small fw-semibold">Content *</label><textarea name="content" class="form-control" rows="3" required></textarea></div>
                        <div class="col-12"><button class="btn btn-primary"><i class="bi bi-send me-2"></i>Post</button></div>
                    </div>
                </form>
            </div>
        </div>
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-list-ul me-2"></i>All Announcements</span></div>
            <div class="chart-body p-3">
                <?php foreach ($announcements??[] as $ann):
                    $pc=['urgent'=>'danger','high'=>'warning','normal'=>'primary','low'=>'secondary'][$ann['priority']]??'secondary';
                ?>
                <div class="d-flex justify-content-between align-items-start mb-3 pb-3" style="border-bottom:1px solid rgba(255,255,255,0.07)">
                    <div>
                        <div class="d-flex gap-2 mb-1">
                            <strong class="small"><?= htmlspecialchars($ann['title']) ?></strong>
                            <span class="badge bg-<?=$pc?>"><?= ucfirst($ann['priority']) ?></span>
                        </div>
                        <p class="small text-muted mb-1"><?= htmlspecialchars(substr($ann['content'],0,120)) ?>...</p>
                        <small class="text-muted"><?= date('d M Y H:i', strtotime($ann['created_at'])) ?></small>
                    </div>
                    <form method="POST" action="/placement/officer/announcements/delete/<?= $ann['announcement_id'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= $csrf??'' ?>">
                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
                <?php endforeach; ?>
                <?php if (empty($announcements)): ?><p class="text-muted text-center py-3 small">No announcements yet.</p><?php endif; ?>
            </div>
        </div>
    </div>
</div>
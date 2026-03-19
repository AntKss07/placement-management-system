<!-- views/admin/announcements/index.php -->
<div class="row g-4">
    <!-- Post new announcement -->
    <div class="col-md-4" data-aos="fade-up">
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-plus-circle me-2"></i>New Announcement</span></div>
            <div class="chart-body p-4">
                <form method="POST" action="/placement/admin/announcements/create">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?? '' ?>">
                    <div class="mb-3"><label class="form-label small fw-semibold">Title *</label>
                        <input type="text" name="title" class="form-control" required placeholder="Announcement title"></div>
                    <div class="mb-3"><label class="form-label small fw-semibold">Content *</label>
                        <textarea name="content" class="form-control" rows="4" required placeholder="Write your announcement..."></textarea></div>
                    <div class="mb-3"><label class="form-label small fw-semibold">Target Audience</label>
                        <select name="target_audience" class="form-select">
                            <option value="all">All</option>
                            <option value="students">Students Only</option>
                            <option value="companies">Companies Only</option>
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label small fw-semibold">Priority</label>
                        <select name="priority" class="form-select">
                            <option value="normal">Normal</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                            <option value="low">Low</option>
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label small fw-semibold">Expires At (optional)</label>
                        <input type="datetime-local" name="expires_at" class="form-control flatpickr"></div>
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-megaphone me-2"></i>Post Announcement</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Existing announcements -->
    <div class="col-md-8" data-aos="fade-up" data-aos-delay="100">
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-megaphone me-2"></i>All Announcements</span></div>
            <div class="chart-body p-3">
                <?php foreach (($announcements ?? []) as $ann):
                    $pc = ['urgent'=>'danger','high'=>'warning','normal'=>'primary','low'=>'secondary'][$ann['priority']] ?? 'secondary';
                ?>
                    <div class="card mb-3" style="background:var(--bg-elevated);border-color:rgba(255,255,255,0.07)">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <h6 class="mb-1 fw-bold"><?= htmlspecialchars($ann['title']) ?></h6>
                                    <p class="mb-2 small text-muted"><?= htmlspecialchars($ann['content']) ?></p>
                                    <div class="d-flex gap-2 flex-wrap">
                                        <span class="badge bg-<?= $pc ?>"><?= ucfirst($ann['priority']) ?></span>
                                        <span class="badge bg-dark"><?= ucfirst(str_replace('_',' ',$ann['target_audience'])) ?></span>
                                        <small class="text-muted"><?= date('d M Y H:i', strtotime($ann['created_at'])) ?></small>
                                    </div>
                                </div>
                                <form method="POST" action="/placement/admin/announcements/delete/<?= $ann['announcement_id'] ?>">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf ?? '' ?>">
                                    <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($announcements)): ?><p class="text-muted text-center py-3 small">No announcements yet.</p><?php endif; ?>
            </div>
        </div>
    </div>
</div>
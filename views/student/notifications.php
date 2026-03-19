<!-- views/student/notifications.php -->
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card">
            <div class="chart-header d-flex justify-content-between align-items-center">
                <span class="chart-title"><i class="bi bi-bell me-2"></i>Notifications</span>
                <form method="POST" action="/placement/student/notifications/read_all">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?? '' ?>">
                    <button class="btn btn-sm btn-outline-secondary">Mark All Read</button>
                </form>
            </div>
            <div class="chart-body">
                <?php if (empty($notifications)): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-bell-slash display-6 d-block mb-2 opacity-25"></i>
                        <small>No notifications yet. Stay active!</small>
                    </div>
                <?php endif; ?>
                <?php foreach ($notifications ?? [] as $notif):
                    $nc = ['application'=>'primary','interview'=>'warning','offer'=>'success','system'=>'info','badge'=>'purple'][$notif['type']]??'secondary';
                    $icons = ['application'=>'file-earmark','interview'=>'camera-video','offer'=>'envelope-open','system'=>'gear','badge'=>'trophy'];
                    $ic = $icons[$notif['type']] ?? 'bell';
                ?>
                <div class="d-flex gap-3 align-items-start p-3" style="background:<?= !$notif['is_read']?'rgba(37,99,235,0.06)':'transparent' ?>;border-bottom:1px solid rgba(255,255,255,0.06)">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:38px;height:38px;background:rgba(37,99,235,0.15)">
                        <i class="bi bi-<?=$ic?>" style="color:var(--primary)"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold small"><?= htmlspecialchars($notif['title']) ?></div>
                        <div class="text-muted small"><?= htmlspecialchars($notif['message'] ?? '') ?></div>
                        <div class="text-muted mt-1" style="font-size:.7rem"><?= date('d M Y H:i', strtotime($notif['created_at'])) ?></div>
                    </div>
                    <?php if (!$notif['is_read']): ?>
                        <div class="rounded-circle bg-primary" style="width:8px;height:8px;flex-shrink:0;margin-top:6px"></div>
                    <?php endif; ?>
                    <?php if (!empty($notif['link'])): ?>
                        <a href="<?= htmlspecialchars($notif['link']) ?>" class="btn btn-sm btn-outline-primary">View</a>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
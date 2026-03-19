<!-- views/admin/settings.php -->
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <?php if (!empty($success)): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
        <form method="POST" action="/placement/admin/settings/save">
            <input type="hidden" name="csrf_token" value="<?= $csrf ?? '' ?>">

            <!-- General -->
            <div class="chart-card mb-4">
                <div class="chart-header"><span class="chart-title"><i class="bi bi-info-circle me-2"></i>General Settings</span></div>
                <div class="chart-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label small fw-semibold">Site Name</label>
                            <input type="text" name="settings[site_name]" class="form-control" value="<?= htmlspecialchars($settings['site_name'] ?? '') ?>"></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">College Name</label>
                            <input type="text" name="settings[college_name]" class="form-control" value="<?= htmlspecialchars($settings['college_name'] ?? '') ?>"></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">College Address</label>
                            <input type="text" name="settings[college_address]" class="form-control" value="<?= htmlspecialchars($settings['college_address'] ?? '') ?>"></div>
                        <div class="col-md-3"><label class="form-label small fw-semibold">Placement Year</label>
                            <input type="number" name="settings[placement_year]" class="form-control" value="<?= htmlspecialchars($settings['placement_year'] ?? date('Y')) ?>"></div>
                        <div class="col-md-3"><label class="form-label small fw-semibold">Session Timeout (min)</label>
                            <input type="number" name="settings[session_timeout_mins]" class="form-control" value="<?= htmlspecialchars($settings['session_timeout_mins'] ?? '30') ?>"></div>
                        <div class="col-md-3"><label class="form-label small fw-semibold">Max Resume Size (MB)</label>
                            <input type="number" name="settings[max_resume_size_mb]" class="form-control" value="<?= htmlspecialchars($settings['max_resume_size_mb'] ?? '5') ?>"></div>
                        <div class="col-md-3"><label class="form-label small fw-semibold">Email Notifications</label>
                            <select name="settings[email_notifications]" class="form-select">
                                <option value="true" <?= ($settings['email_notifications']??'true')==='true'?'selected':'' ?>>Enabled</option>
                                <option value="false" <?= ($settings['email_notifications']??'')==='false'?'selected':'' ?>>Disabled</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SMTP -->
            <div class="chart-card mb-4">
                <div class="chart-header"><span class="chart-title"><i class="bi bi-envelope me-2"></i>Email / SMTP Settings</span></div>
                <div class="chart-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4"><label class="form-label small fw-semibold">SMTP Host</label>
                            <input type="text" name="settings[smtp_host]" class="form-control" value="<?= htmlspecialchars($settings['smtp_host'] ?? 'smtp.gmail.com') ?>"></div>
                        <div class="col-md-2"><label class="form-label small fw-semibold">Port</label>
                            <input type="number" name="settings[smtp_port]" class="form-control" value="<?= htmlspecialchars($settings['smtp_port'] ?? '587') ?>"></div>
                        <div class="col-md-3"><label class="form-label small fw-semibold">SMTP Email</label>
                            <input type="email" name="settings[smtp_user]" class="form-control" value="<?= htmlspecialchars($settings['smtp_user'] ?? '') ?>"></div>
                        <div class="col-md-3"><label class="form-label small fw-semibold">SMTP Password</label>
                            <input type="password" name="settings[smtp_pass]" class="form-control" placeholder="••••••••"></div>
                        <div class="col-md-4"><label class="form-label small fw-semibold">From Name</label>
                            <input type="text" name="settings[smtp_from_name]" class="form-control" value="<?= htmlspecialchars($settings['smtp_from_name'] ?? 'Smart Placement Portal') ?>"></div>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary px-5"><i class="bi bi-save me-2"></i>Save Settings</button>
        </form>
    </div>
</div>
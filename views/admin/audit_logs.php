<!-- views/admin/audit_logs.php -->
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card">
            <div class="chart-header d-flex justify-content-between">
                <span class="chart-title"><i class="bi bi-clock-history me-2"></i>Audit Logs</span>
                <small class="text-muted">Last 500 entries</small>
            </div>
            <div class="table-responsive">
                <table class="table table-hover datatable mb-0 table-sm">
                    <thead><tr><th>Time</th><th>User</th><th>Role</th><th>Action</th><th>Table</th><th>IP</th></tr></thead>
                    <tbody>
                    <?php foreach (($logs ?? []) as $log): ?>
                        <tr>
                            <td><small class="text-muted"><?= date('d M y H:i', strtotime($log['created_at'])) ?></small></td>
                            <td><?= htmlspecialchars($log['user_name'] ?? 'System') ?></td>
                            <td><span class="badge bg-dark text-capitalize"><?= htmlspecialchars($log['user_type'] ?? '') ?></span></td>
                            <td>
                                <?php
                                $actionColors = ['login'=>'success','logout'=>'secondary','failed_login'=>'danger','create'=>'primary','update'=>'warning','delete'=>'danger'];
                                $ac = $actionColors[strtolower(explode(' ',$log['action'])[0] ?? '')] ?? 'info';
                                ?>
                                <span class="badge bg-<?= $ac ?>"><?= htmlspecialchars($log['action']) ?></span>
                            </td>
                            <td><code class="small"><?= htmlspecialchars($log['table_name'] ?? '-') ?></code></td>
                            <td><small class="text-muted"><?= htmlspecialchars($log['ip_address'] ?? '') ?></small></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($logs)): ?><tr><td colspan="6" class="text-center text-muted py-4">No audit logs yet.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $pageTitle = 'Reset Password'; ?>
<div class="text-center mb-4">
    <div class="mb-3"><i class="bi bi-lock-fill fs-1 text-success"></i></div>
    <h2 class="fw-bold">Set New Password</h2>
    <p class="text-muted">Choose a strong password for your account.</p>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="/placement/reset-password" novalidate id="resetForm">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
    <div class="mb-3">
        <label class="form-label fw-medium">New Password</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" class="form-control" name="password" id="password"
                   placeholder="Min 8 chars, 1 uppercase, 1 number" required minlength="8">
        </div>
        <div class="form-text">
            <span id="strength-text" class="fw-medium"></span>
        </div>
    </div>
    <div class="mb-4">
        <label class="form-label fw-medium">Confirm Password</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
            <input type="password" class="form-control" name="confirm_password" id="confirm_password"
                   placeholder="Re-enter password" required>
        </div>
    </div>
    <button type="submit" class="btn btn-success w-100 btn-lg fw-semibold">
        <i class="bi bi-arrow-right-circle me-2"></i>Reset Password
    </button>
</form>

<script>
const pwd = document.getElementById('password');
const strengthEl = document.getElementById('strength-text');
pwd.addEventListener('input', function() {
    const v = this.value;
    let score = 0;
    if (v.length >= 8) score++;
    if (/[A-Z]/.test(v)) score++;
    if (/[0-9]/.test(v)) score++;
    if (/[^A-Za-z0-9]/.test(v)) score++;
    const labels = ['', 'Weak', 'Fair', 'Strong', 'Very Strong'];
    const colors = ['', 'text-danger', 'text-warning', 'text-info', 'text-success'];
    strengthEl.textContent   = labels[score] || '';
    strengthEl.className     = colors[score] || '';
});
document.getElementById('resetForm').addEventListener('submit', function(e) {
    const p1 = document.getElementById('password').value;
    const p2 = document.getElementById('confirm_password').value;
    if (p1 !== p2) { e.preventDefault(); alert('Passwords do not match!'); }
});
</script>

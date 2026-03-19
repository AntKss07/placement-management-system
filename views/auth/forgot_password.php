<?php $pageTitle = 'Forgot Password'; ?>
<div class="text-center mb-4">
    <div class="mb-3"><i class="bi bi-key-fill fs-1 text-warning"></i></div>
    <h2 class="fw-bold">Forgot Password?</h2>
    <p class="text-muted">Enter your registered email and we'll send you an OTP.</p>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="/placement/forgot-password" novalidate>
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
    <div class="mb-4">
        <label for="email" class="form-label fw-medium">Email Address</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" class="form-control" id="email" name="email"
                   placeholder="your@email.com" required autofocus>
        </div>
    </div>
    <button type="submit" class="btn btn-warning w-100 btn-lg fw-semibold text-dark">
        <i class="bi bi-send me-2"></i>Send OTP
    </button>
</form>
<div class="text-center mt-3">
    <a href="/placement/login" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Back to Login</a>
</div>

<?php
$pageTitle = 'Login';
?>
<!-- Login Page Title -->
<div class="text-center mb-4">
    <div class="auth-logo-mobile d-lg-none mb-3">
        <i class="bi bi-mortarboard-fill fs-1 text-primary"></i>
    </div>
    <h2 class="fw-bold">Welcome Back</h2>
    <p class="text-muted">Sign in to your placement portal</p>
</div>

<?php if (!empty($reason) && $reason === 'timeout'): ?>
    <div class="alert alert-warning"><i class="bi bi-clock me-2"></i>Your session expired. Please log in again.</div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i>
        <?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (!empty($_SESSION['flash_success'])): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($_SESSION['flash_success']) ?></div>
    <?php unset($_SESSION['flash_success']); ?>
<?php endif; ?>

<form method="POST" action="/placement/login" id="loginForm" novalidate>
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

    <div class="mb-3">
        <label for="email" class="form-label fw-medium">Email Address</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" class="form-control" id="email" name="email"
                   placeholder="your@email.com" required autofocus
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            <div class="invalid-feedback">Please enter a valid email address.</div>
        </div>
    </div>

    <div class="mb-3">
        <div class="d-flex justify-content-between">
            <label for="password" class="form-label fw-medium">Password</label>
            <a href="/placement/forgot-password" class="small text-decoration-none">Forgot password?</a>
        </div>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" class="form-control" id="password" name="password"
                   placeholder="Enter your password" required>
            <button class="btn btn-outline-secondary" type="button" id="toggle-password" tabindex="-1">
                <i class="bi bi-eye" id="pwd-icon"></i>
            </button>
            <div class="invalid-feedback">Please enter your password.</div>
        </div>
    </div>

    <div class="mb-4 d-flex align-items-center gap-3">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="remember_me" name="remember_me">
            <label class="form-check-label small" for="remember_me">Remember me for 7 days</label>
        </div>
    </div>

    <button type="submit" class="btn btn-primary w-100 btn-lg fw-semibold" id="loginBtn">
        <span class="btn-text"><i class="bi bi-box-arrow-in-right me-2"></i>Sign In</span>
        <span class="spinner-border spinner-border-sm d-none" id="loginSpinner" role="status"></span>
    </button>
</form>

<hr class="my-4">
<div class="text-center">
    <small class="text-muted">
        <i class="bi bi-shield-check me-1"></i>
        Roles: Admin · Company · Student · Officer · Mentor · Expert
    </small>
</div>

<script>
// Password toggle
document.getElementById('toggle-password').addEventListener('click', function() {
    const pwd   = document.getElementById('password');
    const icon  = document.getElementById('pwd-icon');
    if (pwd.type === 'password') {
        pwd.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        pwd.type = 'password';
        icon.className = 'bi bi-eye';
    }
});

// Show spinner on submit
document.getElementById('loginForm').addEventListener('submit', function(e) {
    const btn     = document.getElementById('loginBtn');
    const txt     = btn.querySelector('.btn-text');
    const spinner = document.getElementById('loginSpinner');
    if (this.checkValidity()) {
        btn.disabled = true;
        txt.classList.add('d-none');
        spinner.classList.remove('d-none');
    }
    this.classList.add('was-validated');
});
</script>

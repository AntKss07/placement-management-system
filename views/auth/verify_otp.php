<?php $pageTitle = 'Verify OTP'; ?>
<div class="text-center mb-4">
    <div class="mb-3"><i class="bi bi-shield-lock-fill fs-1 text-info"></i></div>
    <h2 class="fw-bold">Verify OTP</h2>
    <p class="text-muted">Enter the 6-digit code sent to <strong><?= htmlspecialchars($email ?? 'your email') ?></strong></p>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="/placement/verify-otp">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
    <div class="mb-4">
        <label class="form-label fw-medium">6-Digit OTP</label>
        <input type="text" class="form-control form-control-lg text-center fs-3 fw-bold letter-spacing-3"
               name="otp" id="otp" maxlength="6" pattern="\d{6}" placeholder="— — — — — —"
               required autofocus inputmode="numeric" autocomplete="one-time-code">
        <div class="form-text text-center">OTP expires in 10 minutes</div>
    </div>
    <button type="submit" class="btn btn-info w-100 btn-lg fw-semibold">
        <i class="bi bi-check2-circle me-2"></i>Verify OTP
    </button>
</form>

<div class="text-center mt-3">
    <a href="/placement/forgot-password" class="text-decoration-none small">
        <i class="bi bi-arrow-left me-1"></i>Resend OTP
    </a>
</div>

<!-- Countdown timer -->
<div class="text-center mt-3" id="countdown-wrapper">
    <span class="badge bg-secondary fs-6" id="countdown">10:00</span>
</div>
<script>
let secs = 600;
const el = document.getElementById('countdown');
const timer = setInterval(() => {
    secs--;
    const m = String(Math.floor(secs / 60)).padStart(2,'0');
    const s = String(secs % 60).padStart(2,'0');
    el.textContent = m + ':' + s;
    if (secs <= 0) { clearInterval(timer); el.textContent = 'Expired'; el.className = 'badge bg-danger fs-6'; }
}, 1000);
</script>

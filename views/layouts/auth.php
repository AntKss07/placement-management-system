<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Login') ?> | <?= htmlspecialchars(SystemSetting::get('site_name', 'Placement Portal')) ?></title>
    <meta name="description" content="Login to Smart Placement Management System">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5.3 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- AOS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <!-- Custom -->
    <link rel="stylesheet" href="/placement/assets/css/style.css">
    <style>
        :root { --font-main: 'Inter', sans-serif; }
        body { font-family: var(--font-main); min-height: 100vh; }
    </style>
</head>
<body class="auth-body">

    <div class="auth-wrapper">
        <!-- Left Branding Panel -->
        <div class="auth-branding d-none d-lg-flex flex-column" data-aos="fade-right" data-aos-duration="800">
            <div class="auth-brand-content">
                <div class="auth-logo-circle mb-4">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <h1 class="auth-brand-title"><?= htmlspecialchars(SystemSetting::get('site_name', 'Smart Placement Portal')) ?></h1>
                <p class="auth-brand-subtitle"><?= htmlspecialchars(SystemSetting::get('college_name', 'Your College')) ?></p>
                <p class="auth-tagline">"Connecting Talent with Opportunity"</p>

                <div class="auth-stats mt-5">
                    <div class="auth-stat">
                        <span class="auth-stat-number" id="stat-placed">500+</span>
                        <span class="auth-stat-label">Students Placed</span>
                    </div>
                    <div class="auth-stat">
                        <span class="auth-stat-number">50+</span>
                        <span class="auth-stat-label">Companies</span>
                    </div>
                    <div class="auth-stat">
                        <span class="auth-stat-number">12 LPA</span>
                        <span class="auth-stat-label">Highest Package</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Form Panel -->
        <div class="auth-form-panel d-flex align-items-center justify-content-center">
            <div class="auth-card" data-aos="fade-up" data-aos-duration="600">
                <?= $content ?>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ once: true });
    // Auto-dismiss flash alerts after 5s
    document.querySelectorAll('[data-auto-dismiss]').forEach(el => {
        setTimeout(() => { const bs = bootstrap.Alert.getOrCreateInstance(el); bs && bs.close(); },
            parseInt(el.dataset.autoDismiss || 5000));
    });
</script>
</body>
</html>

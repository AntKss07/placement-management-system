<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?> | <?= htmlspecialchars(SystemSetting::get('site_name', 'Placement Portal')) ?></title>
    <meta name="description" content="Smart Placement Management System — <?= htmlspecialchars(SystemSetting::get('college_name', 'Your College')) ?>">

    <!-- Bootstrap 5.3 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
    <!-- Select2, Flatpickr, AOS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/placement/assets/css/style.css">
    <link rel="stylesheet" href="/placement/assets/css/dashboard.css">
    <?= $extraCss ?? '' ?>
</head>
<body class="placement-app">

<div class="d-flex" id="app-wrapper">

    <!-- ════ SIDEBAR ════ -->
    <nav id="sidebar" class="sidebar d-flex flex-column">
        <div class="sidebar-brand">
            <div class="sidebar-logo">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <div class="sidebar-brand-text">
                <span class="brand-name"><?= htmlspecialchars(SystemSetting::get('site_name', 'Placement Portal')) ?></span>
                <small class="brand-college text-truncate d-block"><?= htmlspecialchars(SystemSetting::get('college_name', 'College')) ?></small>
            </div>
        </div>

        <!-- Role-based navigation -->
        <?php
        $role = $_SESSION['user']['role'] ?? 'guest';
        $partialFile = APP_ROOT . "/views/partials/sidebar_{$role}.php";
        if (file_exists($partialFile)) require $partialFile;
        ?>

        <!-- Sidebar footer: user info + logout -->
        <div class="sidebar-footer mt-auto">
            <div class="sidebar-user">
                <?php $photo = $_SESSION['user']['photo'] ?? null; ?>
                <img src="<?= $photo ? (BASE_URL . '/' . htmlspecialchars($photo)) : (BASE_URL . '/assets/img/default-avatar.png') ?>"
                     class="sidebar-avatar" alt="Avatar" onerror="this.src='<?= BASE_URL ?>/assets/img/default-avatar.png'">
                <div class="sidebar-user-info">
                    <span class="sidebar-username"><?= htmlspecialchars($_SESSION['user']['name'] ?? '') ?></span>
                    <span class="sidebar-role badge bg-primary"><?= ucfirst($role) ?></span>
                </div>
            </div>
            <a href="/placement/logout" class="btn-logout" title="Logout">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </nav>

    <!-- ════ MAIN CONTENT ════ -->
    <main class="main-content flex-grow-1" id="main-content">

        <!-- Top bar -->
        <div class="topbar d-flex align-items-center px-4 py-2 gap-3">
            <button class="btn btn-sm btn-icon" id="sidebar-toggle" title="Toggle Sidebar">
                <i class="bi bi-list fs-5"></i>
            </button>

            <div class="topbar-breadcrumb flex-grow-1">
                <?php if (!empty($pageTitle)): ?>
                    <h5 class="mb-0 fw-semibold"><?= htmlspecialchars($pageTitle) ?></h5>
                <?php endif ?>
            </div>

            <!-- Search -->
            <div class="topbar-search d-none d-md-block">
                <form action="/placement/<?= $role ?>/search" method="GET" class="d-flex">
                    <div class="input-group input-group-sm">
                        <input type="text" name="q" class="form-control" placeholder="Search…" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                        <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
                    </div>
                </form>
            </div>

            <!-- Notification Bell -->
            <div class="position-relative">
                <a href="/placement/<?= $role ?>/notifications" class="btn btn-sm btn-icon" title="Notifications">
                    <i class="bi bi-bell fs-5"></i>
                    <span id="notif-badge" class="badge bg-danger position-absolute top-0 start-100 translate-middle rounded-pill" style="display:none;font-size:0.65rem">0</span>
                </a>
            </div>

            <!-- Dark/Light Toggle -->
            <button class="btn btn-sm btn-icon" id="theme-toggle" title="Toggle Theme">
                <i class="bi bi-moon-stars" id="theme-icon"></i>
            </button>
        </div>

        <!-- Flash messages -->
        <?php if (!empty($_SESSION['flash_success'])): ?>
            <div class="alert alert-success alert-dismissible mx-4 mt-3 fade show" role="alert" data-auto-dismiss="5000">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= htmlspecialchars($_SESSION['flash_success']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['flash_error'])): ?>
            <div class="alert alert-danger alert-dismissible mx-4 mt-3 fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= htmlspecialchars($_SESSION['flash_error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['flash_error']); ?>
        <?php endif; ?>

        <!-- Page content -->
        <div class="content-area p-4">
            <?= $content ?>
        </div>

    </main>
</div>

<!-- ════ SCRIPTS ════ -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
<script src="/placement/assets/js/app.js"></script>
<?= $extraJs ?? '' ?>
</body>
</html>

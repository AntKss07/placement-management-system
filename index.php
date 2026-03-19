<?php
// ─────────────────────────────────────────────────────────
// FRONT CONTROLLER — index.php
// All requests routed here by .htaccess
// ─────────────────────────────────────────────────────────
define('APP_ROOT', __DIR__);
define('DS', DIRECTORY_SEPARATOR);

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' cdn.jsdelivr.net cdnjs.cloudflare.com unpkg.com code.jquery.com maps.googleapis.com; style-src 'self' 'unsafe-inline' cdn.jsdelivr.net cdnjs.cloudflare.com unpkg.com; font-src cdn.jsdelivr.net cdnjs.cloudflare.com; img-src 'self' data: *; connect-src 'self' maps.googleapis.com");

// Composer autoload
require_once APP_ROOT . '/vendor/autoload.php';

// Core files
require_once APP_ROOT . '/config/database.php';
require_once APP_ROOT . '/config/constants.php';
require_once APP_ROOT . '/core/Controller.php';
require_once APP_ROOT . '/core/Model.php';
require_once APP_ROOT . '/core/Router.php';
require_once APP_ROOT . '/models/SystemSetting.php';
require_once APP_ROOT . '/utils/EmailService.php';
require_once APP_ROOT . '/utils/EligibilityEngine.php';
require_once APP_ROOT . '/utils/BadgeEngine.php';
require_once APP_ROOT . '/utils/FileUploader.php';
require_once APP_ROOT . '/utils/RecommendationEngine.php';

// Session: secure settings
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => false,    // Set true in production (HTTPS)
    'httponly' => true,
    'samesite' => 'Strict',
]);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Route the request
$url    = trim($_GET['url'] ?? '', '/');
$router = new Router();
$router->dispatch($url);

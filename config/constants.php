<?php
// ─────────────────────────────────────────────────────────
// CONSTANTS — App-wide paths and limits
// ─────────────────────────────────────────────────────────

define('BASE_URL',      'http://localhost/placement');
define('UPLOAD_PATH',   APP_ROOT . '/uploads/');
define('ASSET_PATH',    BASE_URL . '/assets/');

// Upload size limits (MB)
define('MAX_PHOTO_MB',        2);
define('MAX_RESUME_MB',       5);
define('MAX_LOGO_MB',         2);
define('MAX_OFFER_LETTER_MB', 10);
define('MAX_CERT_MB',         5);

// Pagination
define('ITEMS_PER_PAGE', 15);

// Assessment
define('ASSESSMENT_TIME_SECS',  600);  // 10 minutes
define('ASSESSMENT_QUESTIONS',  10);   // questions per test

// XP thresholds for levels
define('XP_RISING_STAR', 100);
define('XP_ACHIEVER',    300);
define('XP_PRO',         600);
define('XP_ELITE',      1000);
define('XP_LEGEND',     2000);

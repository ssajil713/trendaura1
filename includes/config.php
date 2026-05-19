<?php
// Database Configuration
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'ecomai');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

// Application Configuration
$siteUrl = getenv('SITE_URL') ?: 'http://localhost/e-com-ai';
define('SITE_NAME', getenv('SITE_NAME') ?: 'Trend_Aura');
define('SITE_TAGLINE', 'Your Premium Shopping Destination');
define('SITE_EMAIL', getenv('SITE_EMAIL') ?: 'support@trendaura.com');
define('SITE_URL', $siteUrl);
define('ADMIN_URL', SITE_URL . '/admin');
define('UPLOAD_PATH', __DIR__ . '/../assets/uploads/');
define('UPLOAD_URL', SITE_URL . '/assets/uploads/');

// Security
define('CSRF_TOKEN_SECRET', getenv('CSRF_TOKEN_SECRET') ?: 'ecomai_csrf_secret_key_2026');
define('SESSION_TIMEOUT', 86400);
define('REMOTE_TOKEN_EXPIRY', 2592000);

// Pagination
define('ITEMS_PER_PAGE', 12);
define('ADMIN_ITEMS_PER_PAGE', 20);

// Currency
define('CURRENCY_SYMBOL', '₹');
define('CURRENCY_CODE', 'INR');

// Tax & Shipping
define('TAX_RATE', 18);
define('FREE_SHIPPING_MIN', 499);
define('SHIPPING_CHARGE', 49);

// Session
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', isset($_SERVER['HTTPS']) ? 1 : 0);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_samesite', 'Lax');
session_start();

// Error Reporting
if (getenv('APP_ENV') === 'production') {
    error_reporting(0);
    ini_set('display_errors', 0);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../error.log');

// Timezone
date_default_timezone_set('Asia/Kolkata');

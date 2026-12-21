<?php
declare(strict_types=1);

define('APP_NAME', 'UrbanNest Realty');
define('BASE_URL', '/real-estate'); // Change for production, e.g. https://example.com
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'real_estate');
define('DB_USER', 'root');
define('DB_PASS', '');
define('UPLOAD_DIR', dirname(__DIR__) . '/uploads/');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024);

date_default_timezone_set('Asia/Kolkata');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

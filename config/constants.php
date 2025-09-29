<?php
// Application constants
define('SITE_NAME', 'SEDCO Staff Hub');
define('SITE_VERSION', '1.0.0');
define('COMPANY_NAME', 'SEDCO');
define('DEFAULT_TIMEZONE', 'Asia/Kuala_Lumpur');
define('DEFAULT_LANGUAGE', 'en');

// Path constants
define('ROOT_PATH', dirname(__DIR__));
define('ASSETS_PATH', ROOT_PATH . '/assets');
define('IMG_PATH', ROOT_PATH . '/img');

// Database table names
define('TABLE_USERS', 'users');
define('TABLE_ADMIN', 'admin');
define('TABLE_AUDIT_LOGS', 'audit_logs');

// Session keys
define('SESSION_ADMIN_LOGIN', 'admin_logged_in');
define('SESSION_ADMIN_ID', 'admin_id');
define('SESSION_ADMIN_USERNAME', 'admin_username');
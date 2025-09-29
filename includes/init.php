<?php
session_start();
require_once '../assets/db_config.php';
require_once 'config/constants.php';
require_once 'includes/functions.php';

// Set default timezone
date_default_timezone_set(DEFAULT_TIMEZONE);

// Error reporting in development
if ($_SERVER['SERVER_NAME'] === 'localhost') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
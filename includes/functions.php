<?php
require_once './config/constants.php';

/**
 * Log audit trail
 */
function logAuditTrail($action, $details) {
    global $conn;
    $admin_username = $_SESSION[SESSION_ADMIN_USERNAME] ?? 'System';
    
    $stmt = $conn->prepare("INSERT INTO audit_logs (username, action, details, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("sss", $admin_username, $action, $details);
    $stmt->execute();
}

/**
 * Validate admin session
 */
function validateAdminSession() {
    if (!isset($_SESSION[SESSION_ADMIN_LOGIN])) {
        header("Location: index.php");
        exit();
    }
}

/**
 * Sanitize input
 */
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Format date
 */
function formatDate($date, $format = 'Y-m-d H:i:s') {
    return date($format, strtotime($date));
}
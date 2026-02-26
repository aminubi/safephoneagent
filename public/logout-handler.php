<?php
/**
 * Logout Handler
 */

session_start();

if (isset($_SESSION['user_id'])) {
    define('BASE_PATH', dirname(__DIR__));
    require_once BASE_PATH . '/vendor/autoload.php';
    require_once BASE_PATH . '/src/AuditLog.php';
    
    try {
        $auditLog = new \App\AuditLog();
        $auditLog->log($_SESSION['user_id'], 'user_logout', $_SESSION['user_id']);
    } catch (\Exception $e) {}
}

session_destroy();
redirect('../pages/login.php');

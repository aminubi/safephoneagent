<?php
/**
 * Admin - Password Reset Handler
 */

session_start();
define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/vendor/autoload.php';
require_once BASE_PATH . '/src/helpers.php';

use App\Database;
use App\AuditLog;

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'super_admin'])) {
    redirect('../pages/login.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../pages/dashboard/admin.php');
}

try {
    $adminId = $_SESSION['user_id'];
    $targetUserId = $_POST['user_id'] ?? '';
    
    if (empty($targetUserId)) {
        $_SESSION['error'] = 'Invalid user ID';
        redirect('../pages/dashboard/admin.php');
    }
    
    // Generate temporary password
    $tempPassword = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789'), 0, 10);
    $hashedPassword = hashPassword($tempPassword);
    
    $db = Database::getInstance();
    $db->query("UPDATE users SET password = ? WHERE id = ?", [$hashedPassword, $targetUserId]);
    
    // Log audit
    $auditLog = new AuditLog();
    $auditLog->log($adminId, 'password_reset', $targetUserId, ['reset_by' => 'admin']);
    
    // Store temp password in session to display
    $_SESSION['temp_password'] = $tempPassword;
    $_SESSION['success'] = 'Password reset successfully! Temporary password: <strong>' . $tempPassword . '</strong>';
    
    redirect('../pages/dashboard/admin.php');
    
} catch (\Exception $e) {
    error_log("Password reset error: " . $e->getMessage());
    $_SESSION['error'] = 'Password reset failed: ' . $e->getMessage();
    redirect('../pages/dashboard/admin.php');
}

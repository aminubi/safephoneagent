<?php
/**
 * Admin - Delete User Handler
 */

session_start();
define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/vendor/autoload.php';
require_once BASE_PATH . '/src/helpers.php';

use App\Database;
use App\AuditLog;

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'super_admin') {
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
    
    // Prevent deleting yourself
    if ($targetUserId === $adminId) {
        $_SESSION['error'] = 'Cannot delete your own account';
        redirect('../pages/dashboard/admin.php');
    }
    
    $db = Database::getInstance();
    
    // Get user email before deletion for audit
    $user = $db->fetch("SELECT email FROM users WHERE id = ?", [$targetUserId]);
    
    // Delete user (cascade will handle related records)
    $db->query("DELETE FROM users WHERE id = ?", [$targetUserId]);
    
    // Log audit
    $auditLog = new AuditLog();
    $auditLog->log($adminId, 'user_deleted', $targetUserId, ['deleted_email' => $user['email'] ?? 'unknown']);
    
    $_SESSION['success'] = 'User deleted successfully';
    redirect('../pages/dashboard/admin.php');
    
} catch (\Exception $e) {
    error_log("Delete user error: " . $e->getMessage());
    $_SESSION['error'] = 'Delete failed: ' . $e->getMessage();
    redirect('../pages/dashboard/admin.php');
}

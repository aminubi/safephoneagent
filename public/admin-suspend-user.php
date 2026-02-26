<?php
/**
 * Admin - Suspend/Activate User Handler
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
    $action = $_POST['action'] ?? ''; // suspend or activate
    
    if (empty($targetUserId) || !in_array($action, ['suspend', 'activate'])) {
        $_SESSION['error'] = 'Invalid request';
        redirect('../pages/dashboard/admin.php');
    }
    
    $db = Database::getInstance();
    
    if ($action === 'suspend') {
        // Add suspended role
        $db->query("INSERT INTO user_roles (id, user_id, role, created_at) VALUES (?, ?, 'suspended', NOW()) 
                    ON DUPLICATE KEY UPDATE role = 'suspended'", 
                    [generateUuid(), $targetUserId]);
        $_SESSION['success'] = 'User account suspended successfully';
    } else {
        // Revert to pending
        $db->query("UPDATE user_roles SET role = 'pending' WHERE user_id = ?", [$targetUserId]);
        $_SESSION['success'] = 'User account activated successfully';
    }
    
    // Log audit
    $auditLog = new AuditLog();
    $auditLog->log($adminId, 'user_account_' . $action, $targetUserId, ['action' => $action]);
    
    redirect('../pages/dashboard/admin.php');
    
} catch (\Exception $e) {
    error_log("Suspend/Activate error: " . $e->getMessage());
    $_SESSION['error'] = 'Operation failed: ' . $e->getMessage();
    redirect('../pages/dashboard/admin.php');
}

<?php
/**
 * Update User Role Handler (Super Admin Only)
 */

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'super_admin') {
    redirect('../pages/login.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../pages/dashboard/super-admin.php');
}

define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/vendor/autoload.php';
require_once BASE_PATH . '/src/helpers.php';

use App\UserRole;
use App\AuditLog;

try {
    $superAdminId = $_SESSION['user_id'];
    $targetUserId = $_POST['user_id'] ?? '';
    $newRole = $_POST['role'] ?? '';
    
    $validRoles = ['super_admin', 'admin', 'moderator', 'certified_agent', 'pending', 'rejected', 'expired'];
    
    if (empty($targetUserId) || empty($newRole) || !in_array($newRole, $validRoles)) {
        $_SESSION['error'] = 'Invalid request';
        redirect('../pages/dashboard/super-admin.php');
    }
    
    $userRoleModel = new UserRole();
    $userRoleModel->setUserRole($targetUserId, $newRole);
    
    $auditLog = new AuditLog();
    $auditLog->log($superAdminId, 'user_role_updated', $targetUserId, ['new_role' => $newRole]);
    
    $_SESSION['success'] = 'User role updated successfully!';
    redirect('../pages/dashboard/super-admin.php');
    
} catch (\Exception $e) {
    error_log("Update role error: " . $e->getMessage());
    $_SESSION['error'] = 'Failed to update user role.';
    redirect('../pages/dashboard/super-admin.php');
}

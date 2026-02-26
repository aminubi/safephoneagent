<?php
/**
 * Approve Certification Handler
 */

session_start();
define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/vendor/autoload.php';
require_once BASE_PATH . '/src/helpers.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'super_admin', 'moderator'])) {
    redirect('../pages/login.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../pages/dashboard/admin.php');
}

use App\Certification;
use App\UserRole;
use App\AuditLog;

try {
    $approverId = $_SESSION['user_id'];
    $certId = $_POST['cert_id'] ?? '';

    if (empty($certId)) {
        $_SESSION['error'] = 'Invalid certification ID';
        redirect('../pages/dashboard/admin.php');
    }
    
    $certModel = new Certification();
    $userRoleModel = new UserRole();
    
    $cert = $certModel->findById($certId);
    if (!$cert) {
        $_SESSION['error'] = 'Certification not found';
        redirect('../pages/dashboard/admin.php');
    }
    
    $certModel->approve($certId, $approverId);
    $userRoleModel->setUserRole($cert['user_id'], 'certified_agent');
    
    $auditLog = new AuditLog();
    $auditLog->log($approverId, 'certification_approved', $cert['user_id'], ['certification_id' => $certId]);
    
    $_SESSION['success'] = 'Certification approved successfully!';
    redirect('../pages/dashboard/admin.php');
    
} catch (\Exception $e) {
    $errorMsg = "Approve error: " . $e->getMessage();
    error_log($errorMsg);
    error_log("Trace: " . $e->getTraceAsString());
    $_SESSION['error'] = 'Failed to approve certification: ' . $e->getMessage();
    redirect('../pages/dashboard/admin.php');
}

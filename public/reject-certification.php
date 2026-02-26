<?php
/**
 * Reject Certification Handler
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
    $rejectionReason = $_POST['rejection_reason'] ?? 'No reason provided';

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
    
    $certModel->reject($certId, $rejectionReason, $approverId);
    $userRoleModel->setUserRole($cert['user_id'], 'rejected');
    
    $auditLog = new AuditLog();
    $auditLog->log($approverId, 'certification_rejected', $cert['user_id'], [
        'certification_id' => $certId,
        'reason' => $rejectionReason
    ]);
    
    $_SESSION['success'] = 'Certification rejected';
    redirect('../pages/dashboard/admin.php');
    
} catch (\Exception $e) {
    error_log("Reject error: " . $e->getMessage());
    $_SESSION['error'] = 'Failed to reject certification.';
    redirect('../pages/dashboard/admin.php');
}

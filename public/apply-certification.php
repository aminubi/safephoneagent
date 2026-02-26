<?php
/**
 * Apply for Certification Handler
 */

session_start();

if (!isset($_SESSION['user_id'])) {
    redirect('../pages/login.php');
}

define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/vendor/autoload.php';
require_once BASE_PATH . '/src/helpers.php';

use App\Certification;
use App\AuditLog;

try {
    $userId = $_SESSION['user_id'];
    $certModel = new Certification();
    
    // Check if user already has pending certification
    $existingCerts = $certModel->getByUserId($userId);
    foreach ($existingCerts as $cert) {
        if ($cert['status'] === 'pending_approval') {
            $_SESSION['error'] = 'You already have a pending certification application';
            redirect('../pages/dashboard/agent.php');
        }
    }
    
    // Create certification application
    $certId = $certModel->create($userId);
    
    // Log audit
    $auditLog = new AuditLog();
    $auditLog->log($userId, 'certification_applied', $userId, ['certification_id' => $certId]);
    
    $_SESSION['success'] = 'Certification application submitted successfully!';
    redirect('../pages/dashboard/agent.php');
    
} catch (\Exception $e) {
    error_log("Apply certification error: " . $e->getMessage());
    $_SESSION['error'] = 'Failed to submit application. Please try again.';
    redirect('../pages/dashboard/agent.php');
}

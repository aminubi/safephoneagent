<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Simulate admin login
$_SESSION['user_id'] = '550e8400-e29b-41d4-a716-446655440001';
$_SESSION['email'] = 'admin@safephone.com';
$_SESSION['role'] = 'super_admin';

define('BASE_PATH', __DIR__);
require_once BASE_PATH . '/vendor/autoload.php';
require_once BASE_PATH . '/src/helpers.php';

use App\Certification;
use App\UserRole;
use App\AuditLog;

echo "<h2>Test Approve Certification</h2>";

try {
    $certModel = new Certification();
    $userRoleModel = new UserRole();
    
    // Get pending certification
    $pending = $certModel->getPending();
    
    if (empty($pending)) {
        echo "<p style='color: orange;'>No pending certifications found</p>";
    } else {
        $cert = $pending[0];
        echo "<h3>Found pending certification:</h3>";
        echo "<pre>";
        print_r($cert);
        echo "</pre>";
        
        echo "<h3>Approving...</h3>";
        
        $approverId = $_SESSION['user_id'];
        $certId = $cert['id'];
        
        // Approve
        $certModel->approve($certId, $approverId);
        echo "<p style='color: green;'>✓ Certification approved</p>";
        
        // Update user role
        $userRoleModel->setUserRole($cert['user_id'], 'certified_agent');
        echo "<p style='color: green;'>✓ User role updated to certified_agent</p>";
        
        // Audit log
        $auditLog = new AuditLog();
        $auditLog->log($approverId, 'certification_approved', $cert['user_id'], ['certification_id' => $certId]);
        echo "<p style='color: green;'>✓ Audit log created</p>";
        
        echo "<hr>";
        echo "<h3 style='color: green;'>SUCCESS! Certification approved!</h3>";
        echo "<p><a href='pages/dashboard/admin.php'>Go to Admin Dashboard</a></p>";
    }
    
} catch (\Exception $e) {
    echo "<p style='color: red;'>ERROR: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
}
?>

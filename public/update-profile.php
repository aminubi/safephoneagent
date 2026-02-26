<?php
/**
 * Update Profile Handler
 */

session_start();
define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/vendor/autoload.php';
require_once BASE_PATH . '/src/helpers.php';

use App\Profile;
use App\User;
use App\AuditLog;

if (!isset($_SESSION['user_id'])) {
    redirect('../pages/login.php');
}

try {
    $userId = $_SESSION['user_id'];

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('../pages/dashboard/agent.php');
    }

    $fullName = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $state = isset($_POST['state']) ? trim($_POST['state']) : '';
    $lga = isset($_POST['lga']) ? trim($_POST['lga']) : '';

    if (empty($fullName)) {
        $_SESSION['error'] = 'Full name is required';
        redirect('../pages/dashboard/agent.php');
    }

    $profileModel = new Profile();
    $result = $profileModel->update($userId, [
        'full_name' => $fullName,
        'phone' => $phone,
        'state' => $state,
        'lga' => $lga
    ]);

    if ($result) {
        $userModel = new User();
        $user = $userModel->getUserWithProfileAndRole($userId);
        $_SESSION['full_name'] = $fullName;
        
        $auditLog = new AuditLog();
        $auditLog->log($userId, 'profile_updated', $userId);

        $_SESSION['success'] = 'Profile updated successfully!';
    } else {
        $_SESSION['error'] = 'Failed to update profile';
    }
    
    redirect('../pages/dashboard/agent.php');

} catch (\Exception $e) {
    error_log("Update profile error: " . $e->getMessage());
    $_SESSION['error'] = 'Failed to update profile: ' . $e->getMessage();
    redirect('../pages/dashboard/agent.php');
}

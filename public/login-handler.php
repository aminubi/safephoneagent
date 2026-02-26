<?php
/**
 * Login Handler
 */

session_start();
define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/vendor/autoload.php';
require_once BASE_PATH . '/src/helpers.php';

use App\User;
use App\Auth;
use App\UserRole;
use App\AuditLog;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../pages/login.php');
}

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    $_SESSION['error'] = 'Email and password are required';
    redirect('../pages/login.php');
}

try {
    $userModel = new User();
    $user = $userModel->verifyCredentials($email, $password);

    if (!$user) {
        $_SESSION['error'] = 'Invalid email or password';
        redirect('../pages/login.php');
    }

    $userRoleModel = new UserRole();
    $role = $userRoleModel->getUserRole($user['id']);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $role;
    $_SESSION['full_name'] = '';

    $auditLog = new AuditLog();
    $auditLog->log($user['id'], 'user_login', $user['id']);

    switch ($role) {
        case 'super_admin':
        case 'admin':
        case 'moderator':
            redirect('../pages/dashboard/admin.php');
        default:
            redirect('../pages/dashboard/agent.php');
    }

} catch (\Exception $e) {
    error_log("Login error: " . $e->getMessage());
    $_SESSION['error'] = 'An error occurred. Please try again.';
    redirect('../pages/login.php');
}

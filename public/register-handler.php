<?php
/**
 * Register Handler
 */

session_start();
define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/vendor/autoload.php';
require_once BASE_PATH . '/src/helpers.php';

use App\Database;
use App\User;
use App\Profile;
use App\UserRole;
use App\AuditLog;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../pages/register.php');
}

// Get form data
$fullName = $_POST['full_name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$dob = $_POST['dob'] ?? '';
$state = $_POST['state'] ?? '';
$lga = $_POST['lga'] ?? '';
$address = $_POST['address'] ?? '';
$password = $_POST['password'] ?? '';

// Bank details
$bankName = $_POST['bank_name'] ?? '';
$accountNumber = $_POST['account_number'] ?? '';
$accountName = $_POST['account_name'] ?? '';

if (empty($email) || empty($password)) {
    $_SESSION['error'] = 'Email and password are required';
    redirect('../pages/register.php');
}

if (!isValidEmail($email)) {
    $_SESSION['error'] = 'Invalid email address';
    redirect('../pages/register.php');
}

if (strlen($password) < 6) {
    $_SESSION['error'] = 'Password must be at least 6 characters';
    redirect('../pages/register.php');
}

if (empty($fullName) || empty($phone) || empty($state) || empty($lga)) {
    $_SESSION['error'] = 'Please fill in all required fields';
    redirect('../pages/register.php');
}

try {
    $userModel = new User();

    if ($userModel->findByEmail($email)) {
        $_SESSION['error'] = 'Email already registered';
        redirect('../pages/register.php');
    }

    $db = Database::getInstance();
    $db->beginTransaction();

    $userId = $userModel->create($email, $password);

    $profileModel = new Profile();
    $profileModel->create($userId, $fullName, $email);
    
    // Update profile with additional details
    $profileData = [
        'phone' => $phone,
        'state' => $state,
        'lga' => $lga
    ];
    if (!empty($dob)) $profileData['date_of_birth'] = $dob;
    if (!empty($address)) $profileData['address'] = $address;
    if (!empty($bankName)) $profileData['bank_name'] = $bankName;
    if (!empty($accountNumber)) $profileData['account_number'] = $accountNumber;
    if (!empty($accountName)) $profileData['account_name'] = $accountName;
    
    $profileModel->update($userId, $profileData);

    $userRoleModel = new UserRole();
    $userRoleModel->setUserRole($userId, 'pending');

    $db->commit();

    $auditLog = new AuditLog();
    $auditLog->log($userId, 'user_registered', $userId);

    $_SESSION['success'] = 'Registration successful! Please login.';
    redirect('../pages/login.php');

} catch (\Exception $e) {
    if (isset($db)) $db->rollBack();
    error_log("Registration error: " . $e->getMessage());
    $_SESSION['error'] = 'Registration failed: ' . $e->getMessage();
    redirect('../pages/register.php');
}

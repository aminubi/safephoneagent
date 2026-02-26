<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION['user_id'])) {
    die('Please login first');
}

define('BASE_PATH', __DIR__);
require_once BASE_PATH . '/vendor/autoload.php';

use App\Database;
use App\User;

try {
    $db = Database::getInstance();
    
    // Check if columns exist
    $result = $db->query("SHOW COLUMNS FROM profiles");
    $columns = $result->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<h2>Profile Table Columns</h2>";
    echo "<pre>";
    print_r($columns);
    echo "</pre>";
    
    // Check if bank columns exist
    $bankColumns = ['bank_name', 'account_number', 'account_name'];
    foreach ($bankColumns as $col) {
        if (in_array($col, $columns)) {
            echo "<p style='color: green;'>✓ Column '$col' exists</p>";
        } else {
            echo "<p style='color: red;'>✗ Column '$col' MISSING</p>";
        }
    }
    
    // Get current user profile
    $userId = $_SESSION['user_id'];
    $userModel = new User();
    $user = $userModel->getUserWithProfileAndRole($userId);
    
    echo "<h3>Your Profile Data:</h3>";
    echo "<pre>";
    print_r($user);
    echo "</pre>";
    
    echo "<hr>";
    echo "<h3>Run Migration:</h3>";
    echo "<p>Copy and run this SQL in phpMyAdmin:</p>";
    echo "<pre style='background: #f0f0f0; padding: 10px;'>";
    echo "USE safephoneagent;\n\n";
    echo "ALTER TABLE profiles \n";
    echo "ADD COLUMN IF NOT EXISTS date_of_birth DATE NULL AFTER phone,\n";
    echo "ADD COLUMN IF NOT EXISTS address TEXT NULL AFTER lga,\n";
    echo "ADD COLUMN IF NOT EXISTS bank_name VARCHAR(100) NULL AFTER id_document_url,\n";
    echo "ADD COLUMN IF NOT EXISTS account_number VARCHAR(20) NULL AFTER bank_name,\n";
    echo "ADD COLUMN IF NOT EXISTS account_name VARCHAR(255) NULL AFTER account_number;";
    echo "</pre>";
    
} catch (\Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>

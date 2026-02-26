<?php
// Fix Passwords Script
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('BASE_PATH', __DIR__);
require_once BASE_PATH . '/vendor/autoload.php';

use App\Database;

echo "<h2>Fixing Passwords...</h2>";

try {
    $db = Database::getInstance();
    
    // Update admin password
    $adminHash = password_hash('admin123', PASSWORD_BCRYPT, ['cost' => 12]);
    $db->query("UPDATE users SET password = ? WHERE email = 'admin@safephone.com'", [$adminHash]);
    echo "<p style='color: green;'>✓ Admin password updated</p>";
    
    // Update user password
    $userHash = password_hash('user123', PASSWORD_BCRYPT, ['cost' => 12]);
    $db->query("UPDATE users SET password = ? WHERE email = 'user@example.com'", [$userHash]);
    echo "<p style='color: green;'>✓ User password updated</p>";
    
    echo "<hr>";
    echo "<h3>Test Login Now:</h3>";
    echo "<p><a href='pages/login.php' style='padding: 10px 20px; background: #2563eb; color: white; text-decoration: none; border-radius: 5px;'>Go to Login Page</a></p>";
    echo "<h4>Credentials:</h4>";
    echo "<ul>";
    echo "<li><strong>Super Admin:</strong> admin@safephone.com / admin123</li>";
    echo "<li><strong>Test User:</strong> user@example.com / user123</li>";
    echo "</ul>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    echo "<p>Make sure the database 'safephoneagent' exists and has the users table.</p>";
}
?>

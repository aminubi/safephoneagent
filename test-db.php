<?php
// Test Database Connection and Users
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('BASE_PATH', __DIR__);
require_once BASE_PATH . '/vendor/autoload.php';

use App\Database;
use App\User;
use App\UserRole;

echo "<h2>Database Connection Test</h2>";

try {
    $db = Database::getInstance();
    echo "<p style='color: green;'>✓ Database connection successful!</p>";
    
    // Check if users table exists
    $result = $db->query("SHOW TABLES LIKE 'users'");
    if ($result->rowCount() > 0) {
        echo "<p style='color: green;'>✓ Users table exists</p>";
        
        // List all users
        $users = $db->fetchAll("SELECT id, email, created_at FROM users");
        echo "<h3>Users in database:</h3>";
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>ID</th><th>Email</th><th>Created</th></tr>";
        foreach ($users as $user) {
            echo "<tr><td>{$user['id']}</td><td>{$user['email']}</td><td>{$user['created_at']}</td></tr>";
        }
        echo "</table>";
        
        // Test login for each user
        echo "<h3>Login Test:</h3>";
        $userModel = new User();
        $testPasswords = [
            'admin@safephone.com' => 'admin123',
            'user@example.com' => 'user123'
        ];
        
        foreach ($testPasswords as $email => $password) {
            $user = $userModel->findByEmail($email);
            if ($user) {
                $valid = password_verify($password, $user['password']);
                $status = $valid ? "✓ Valid" : "✗ Invalid password";
                $color = $valid ? "green" : "red";
                echo "<p style='color: {$color};'>{$email}: {$status}</p>";
                
                // Get role
                $userRoleModel = new UserRole();
                $role = $userRoleModel->getUserRole($user['id']);
                echo "<p>Role: <strong>{$role}</strong></p><hr>";
            } else {
                echo "<p style='color: red;'>{$email}: User not found</p>";
            }
        }
        
    } else {
        echo "<p style='color: red;'>✗ Users table does not exist!</p>";
        echo "<p>Please import database_schema.sql</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Database connection failed!</p>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    echo "<h3>Steps to fix:</h3>";
    echo "<ol>";
    echo "<li>Open phpMyAdmin: <a href='http://localhost/phpmyadmin' target='_blank'>http://localhost/phpmyadmin</a></li>";
    echo "<li>Create database: <strong>safephoneagent</strong></li>";
    echo "<li>Import: database_schema.sql</li>";
    echo "<li>Import: database_seed.sql (for sample data)</li>";
    echo "</ol>";
}

echo "<hr>";
echo "<h3>Quick Setup Commands:</h3>";
echo "<pre>";
echo "mysql -u root -p -e 'CREATE DATABASE safephoneagent;'\n";
echo "mysql -u root -p safephoneagent < " . BASE_PATH . "/database_schema.sql\n";
echo "mysql -u root -p safephoneagent < " . BASE_PATH . "/database_seed.sql\n";
echo "</pre>";
?>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
define('BASE_PATH', __DIR__);

echo "<h2>Testing Admin Dashboard</h2>";

// Test 1: Session check
echo "<h3>1. Session Check</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Test 2: Database connection
echo "<h3>2. Database Connection</h3>";
try {
    require_once BASE_PATH . '/vendor/autoload.php';
    require_once BASE_PATH . '/src/Database.php';
    
    $db = App\Database::getInstance();
    echo "<p style='color: green;'>✓ Database connected</p>";
    
    // Test 3: Check tables
    echo "<h3>3. Tables Check</h3>";
    $tables = ['users', 'profiles', 'user_roles', 'certifications'];
    foreach ($tables as $table) {
        $result = $db->query("SELECT COUNT(*) as count FROM $table");
        $row = $result->fetch();
        echo "<p>✓ $table: {$row['count']} records</p>";
    }
    
    // Test 4: Check certifications
    echo "<h3>4. Certifications Check</h3>";
    require_once BASE_PATH . '/src/Certification.php';
    $certModel = new App\Certification();
    
    $stats = $certModel->getStatistics();
    echo "<pre>";
    print_r($stats);
    echo "</pre>";
    
    $pending = $certModel->getPending();
    echo "<p>Pending certifications: " . count($pending) . "</p>";
    
    $recent = $certModel->getRecent(10);
    echo "<p>Recent certifications: " . count($recent) . "</p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

// Test 5: Check handler files exist
echo "<h3>5. Handler Files Check</h3>";
$handlers = [
    'approve-certification.php',
    'reject-certification.php',
    'logout-handler.php'
];
foreach ($handlers as $file) {
    $path = BASE_PATH . '/public/' . $file;
    if (file_exists($path)) {
        echo "<p style='color: green;'>✓ $file exists</p>";
    } else {
        echo "<p style='color: red;'>✗ $file NOT found</p>";
    }
}

echo "<hr>";
echo "<h3>Quick Links:</h3>";
echo "<p><a href='pages/login.php'>Login Page</a></p>";
echo "<p><a href='pages/dashboard/admin.php'>Admin Dashboard</a></p>";
?>

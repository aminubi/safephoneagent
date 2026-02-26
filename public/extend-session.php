<?php
/**
 * Extend Session Handler
 */

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

// Reset session timers
$_SESSION['last_activity'] = time();
$_SESSION['created_at'] = time();

// Regenerate session ID for security
session_regenerate_id(true);

echo json_encode(['success' => true]);

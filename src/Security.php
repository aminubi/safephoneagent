<?php
/**
 * Security Middleware
 * Handles session timeout, CSRF protection, and security headers
 */

namespace App;

class Security {
    public static $sessionTimeout = 1800; // 30 minutes in seconds
    public static $idleTimeout = 900; // 15 minutes idle timeout
    
    /**
     * Initialize security measures
     */
    public static function init() {
        self::startSecureSession();
        self::checkSessionTimeout();
        self::updateActivityTime();
        self::setSecurityHeaders();
    }
    
    /**
     * Start session with secure settings
     */
    private static function startSecureSession() {
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.cookie_httponly', 1);
            ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS
            ini_set('session.use_strict_mode', 1);
            ini_set('session.cookie_samesite', 'Strict');
            session_start();
        }
    }
    
    /**
     * Check if session has timed out
     */
    private static function checkSessionTimeout() {
        $currentTime = time();
        
        // Check last activity time
        if (isset($_SESSION['last_activity'])) {
            $idleTime = $currentTime - $_SESSION['last_activity'];
            
            if ($idleTime > self::$idleTimeout) {
                // Session expired due to inactivity
                self::logoutUser('Session expired due to inactivity');
            }
        }
        
        // Check session creation time
        if (isset($_SESSION['created_at'])) {
            $sessionAge = $currentTime - $_SESSION['created_at'];
            
            if ($sessionAge > self::$sessionTimeout) {
                // Session expired due to age
                self::logoutUser('Session expired. Please login again.');
            }
        }
    }
    
    /**
     * Update last activity timestamp
     */
    private static function updateActivityTime() {
        $_SESSION['last_activity'] = time();
        
        if (!isset($_SESSION['created_at'])) {
            $_SESSION['created_at'] = time();
        }
    }
    
    /**
     * Logout user and redirect
     */
    private static function logoutUser($message = '') {
        session_destroy();
        if ($message) {
            setcookie('session_message', $message, time() + 300, '/safephoneagent/');
        }
        header('Location: /safephoneagent/login');
        exit;
    }
    
    /**
     * Set security headers
     */
    private static function setSecurityHeaders() {
        if (!headers_sent()) {
            header('X-Content-Type-Options: nosniff');
            header('X-Frame-Options: SAMEORIGIN');
            header('X-XSS-Protection: 1; mode=block');
            header('Referrer-Policy: strict-origin-when-cross-origin');
        }
    }
    
    /**
     * Generate CSRF token
     */
    public static function generateCsrfToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Verify CSRF token
     */
    public static function verifyCsrfToken($token) {
        if (empty($_SESSION['csrf_token']) || empty($token)) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * Get session info for monitoring
     */
    public static function getSessionInfo() {
        return [
            'created_at' => $_SESSION['created_at'] ?? null,
            'last_activity' => $_SESSION['last_activity'] ?? null,
            'idle_time' => time() - ($_SESSION['last_activity'] ?? time()),
            'session_age' => time() - ($_SESSION['created_at'] ?? time()),
            'timeout' => self::$sessionTimeout,
            'idle_timeout' => self::$idleTimeout
        ];
    }
    
    /**
     * Regenerate session ID (for privilege escalation prevention)
     */
    public static function regenerateSession() {
        session_regenerate_id(true);
        $_SESSION['created_at'] = time();
    }
    
    /**
     * Sanitize input
     */
    public static function sanitize($data) {
        if (is_array($data)) {
            return array_map([self::class, 'sanitize'], $data);
        }
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Validate email
     */
    public static function isValidEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * Rate limiting - check if too many requests
     */
    public static function checkRateLimit($action, $limit = 5, $timeWindow = 300) {
        $key = 'rate_limit_' . $action;
        $currentTime = time();
        
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = ['count' => 1, 'reset' => $currentTime + $timeWindow];
            return true;
        }
        
        if ($currentTime > $_SESSION[$key]['reset']) {
            $_SESSION[$key] = ['count' => 1, 'reset' => $currentTime + $timeWindow];
            return true;
        }
        
        $_SESSION[$key]['count']++;
        
        if ($_SESSION[$key]['count'] > $limit) {
            return false; // Rate limit exceeded
        }
        
        return true;
    }
}

// Don't auto-initialize - include manually where needed
// Security::init();

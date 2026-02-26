<?php
/**
 * Authentication Class
 */

namespace App;

class Auth {
    private static $secretKey;

    public static function init() {
        $config = require __DIR__ . '/../config/app.php';
        self::$secretKey = $config['jwt_secret'];
    }

    public static function generateToken($userId, $role) {
        $payload = [
            'iat' => time(),
            'exp' => time() + 3600,
            'user_id' => $userId,
            'role' => $role
        ];
        return \Firebase\JWT\JWT::encode($payload, self::$secretKey, 'HS256');
    }

    public static function validateToken($token) {
        try {
            return \Firebase\JWT\JWT::decode($token, new \Firebase\JWT\Key(self::$secretKey, 'HS256'));
        } catch (\Exception $e) {
            return false;
        }
    }

    public static function check() {
        return isset($_SESSION['user_id']) && isset($_SESSION['token']);
    }

    public static function id() {
        return $_SESSION['user_id'] ?? null;
    }

    public static function role() {
        return $_SESSION['role'] ?? null;
    }
}

Auth::init();

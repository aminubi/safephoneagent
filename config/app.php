<?php
/**
 * Application Configuration
 */
return [
    'app_name' => 'SafePhone Agent Certification Portal',
    'base_url' => 'http://localhost/safephoneagent',
    'jwt_secret' => 'safephone-secret-key-change-in-production-2026',
    'jwt_expiry' => 3600,
    'session_lifetime' => 86400,
    'upload_path' => __DIR__ . '/../uploads/',
    'max_file_size' => 5242880,
    'app_env' => 'development',
    'app_debug' => true,
    'mail' => [
        'host' => 'smtp.gmail.com',
        'port' => 587,
        'username' => '',
        'password' => '',
        'from' => 'noreply@safephoneagent.com',
        'from_name' => 'SafePhone Agent Portal',
        'encryption' => 'tls'
    ]
];

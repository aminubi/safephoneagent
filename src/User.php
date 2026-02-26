<?php
/**
 * User Model
 */

namespace App;

require_once __DIR__ . '/helpers.php';

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findByEmail($email) {
        return $this->db->fetch("SELECT * FROM users WHERE email = ?", [$email]);
    }

    public function findById($id) {
        return $this->db->fetch("SELECT * FROM users WHERE id = ?", [$id]);
    }

    public function create($email, $password) {
        $id = generateUuid();
        $hashedPassword = hashPassword($password);
        
        $this->db->insert('users', [
            'id' => $id,
            'email' => $email,
            'password' => $hashedPassword
        ]);

        return $id;
    }

    public function verifyCredentials($email, $password) {
        $user = $this->findByEmail($email);
        if (!$user) return false;
        if (!verifyPassword($password, $user['password'])) return false;
        return $user;
    }

    public function getUserWithProfileAndRole($userId) {
        return $this->db->fetch(
            "SELECT u.*, p.full_name, p.phone, p.date_of_birth, p.state, p.lga, p.address, p.id_document_url, p.bank_name, p.account_number, p.account_name, ur.role
             FROM users u
             LEFT JOIN profiles p ON u.id = p.user_id
             LEFT JOIN user_roles ur ON u.id = ur.user_id
             WHERE u.id = ?",
            [$userId]
        );
    }
}

<?php
/**
 * UserRole Model
 */

namespace App;

require_once __DIR__ . '/helpers.php';

class UserRole {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getUserRole($userId) {
        $result = $this->db->fetch(
            "SELECT role FROM user_roles WHERE user_id = ? ORDER BY created_at DESC LIMIT 1",
            [$userId]
        );
        return $result ? $result['role'] : null;
    }

    public function setUserRole($userId, $role) {
        $id = generateUuid();
        $existingRole = $this->getUserRole($userId);
        
        if ($existingRole) {
            return $this->db->update('user_roles', ['role' => $role], 'user_id = ? AND role = ?', [$userId, $existingRole]);
        } else {
            return $this->db->insert('user_roles', [
                'id' => $id,
                'user_id' => $userId,
                'role' => $role
            ]);
        }
    }

    public function getAllUsersWithRoles() {
        return $this->db->fetchAll(
            "SELECT u.*, ur.role, p.full_name, p.phone, p.state, p.lga,
                    (SELECT COUNT(*) FROM certifications WHERE user_id = u.id) as certification_count
             FROM users u
             JOIN user_roles ur ON u.id = ur.user_id
             LEFT JOIN profiles p ON u.id = p.user_id
             ORDER BY u.created_at DESC"
        );
    }
}

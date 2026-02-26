<?php
/**
 * Profile Model
 */

namespace App;

require_once __DIR__ . '/helpers.php';

class Profile {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findByUserId($userId) {
        return $this->db->fetch("SELECT * FROM profiles WHERE user_id = ?", [$userId]);
    }

    public function create($userId, $fullName, $email) {
        $id = generateUuid();
        $this->db->insert('profiles', [
            'id' => $id,
            'user_id' => $userId,
            'full_name' => $fullName,
            'email' => $email
        ]);
        return $id;
    }

    public function update($userId, $data) {
        $allowedFields = ['full_name', 'phone', 'state', 'lga', 'id_document_url', 'date_of_birth', 'address', 'bank_name', 'account_number', 'account_name'];
        $filteredData = [];
        foreach ($data as $key => $value) {
            if (in_array($key, $allowedFields)) {
                $filteredData[$key] = $value;
            }
        }
        
        if (empty($filteredData)) {
            return false;
        }
        
        return $this->db->update('profiles', $filteredData, 'user_id = ?', [$userId]);
    }
}

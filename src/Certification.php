<?php
/**
 * Certification Model
 */

namespace App;

require_once __DIR__ . '/helpers.php';

class Certification {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findById($id) {
        return $this->db->fetch(
            "SELECT c.*, u.email, p.full_name
             FROM certifications c
             JOIN users u ON c.user_id = u.id
             LEFT JOIN profiles p ON c.user_id = p.user_id
             WHERE c.id = ?",
            [$id]
        );
    }

    public function getByUserId($userId) {
        return $this->db->fetchAll(
            "SELECT c.*, approver.email as approved_by_email
             FROM certifications c
             LEFT JOIN users approver ON c.approved_by = approver.id
             WHERE c.user_id = ?
             ORDER BY c.created_at DESC",
            [$userId]
        );
    }

    public function getPending() {
        return $this->db->fetchAll(
            "SELECT c.*, u.email, p.full_name, p.phone, p.state, p.lga, p.id_document_url
             FROM certifications c
             JOIN users u ON c.user_id = u.id
             LEFT JOIN profiles p ON c.user_id = p.user_id
             WHERE c.status = 'pending_approval'
             ORDER BY c.created_at ASC"
        );
    }

    public function create($userId) {
        $id = generateUuid();
        $this->db->insert('certifications', [
            'id' => $id,
            'user_id' => $userId,
            'status' => 'pending_approval'
        ]);
        return $id;
    }

    public function updateStatus($id, $status, $approvedBy = null, $reason = null, $comment = null) {
        $data = ['status' => $status, 'updated_at' => date('Y-m-d H:i:s')];
        if ($approvedBy) $data['approved_by'] = $approvedBy;
        if ($status === 'certified_agent') {
            $data['valid_from'] = date('Y-m-d H:i:s');
            $data['expires_at'] = date('Y-m-d H:i:s', strtotime('+1 year'));
        }
        if ($status === 'rejected' && $reason) $data['rejection_reason'] = $reason;
        if ($comment) $data['admin_comment'] = $comment;
        return $this->db->update('certifications', $data, 'id = ?', [$id]);
    }

    public function approve($id, $approvedBy) {
        return $this->updateStatus($id, 'certified_agent', $approvedBy);
    }

    public function reject($id, $reason, $approvedBy) {
        return $this->updateStatus($id, 'rejected', $approvedBy, $reason);
    }

    public function getStatistics() {
        return $this->db->fetch(
            "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'pending_approval' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'certified_agent' THEN 1 ELSE 0 END) as certified,
                SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected,
                SUM(CASE WHEN status = 'expired' THEN 1 ELSE 0 END) as expired
             FROM certifications"
        );
    }

    public function getRecent($limit = 10) {
        return $this->db->fetchAll(
            "SELECT c.*, u.email, p.full_name
             FROM certifications c
             JOIN users u ON c.user_id = u.id
             LEFT JOIN profiles p ON c.user_id = p.user_id
             ORDER BY c.created_at DESC
             LIMIT " . (int)$limit
        );
    }
}

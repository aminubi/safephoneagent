<?php
/**
 * AuditLog Model
 */

namespace App;

require_once __DIR__ . '/helpers.php';

class AuditLog {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function log($performedBy, $action, $targetUserId = null, $details = null) {
        $id = generateUuid();
        $this->db->insert('audit_logs', [
            'id' => $id,
            'performed_by' => $performedBy,
            'action' => $action,
            'target_user_id' => $targetUserId,
            'details' => $details ? json_encode($details) : null
        ]);
        return $id;
    }

    public function getLogs($limit = 100, $userId = null) {
        $limit = (int)$limit;
        if ($userId) {
            return $this->db->fetchAll(
                "SELECT al.*, u.email as performed_by_email, target.email as target_user_email
                 FROM audit_logs al
                 JOIN users u ON al.performed_by = u.id
                 LEFT JOIN users target ON al.target_user_id = target.id
                 WHERE al.performed_by = ? OR al.target_user_id = ?
                 ORDER BY al.created_at DESC
                 LIMIT $limit",
                [$userId, $userId]
            );
        }
        return $this->db->fetchAll(
            "SELECT al.*, u.email as performed_by_email, target.email as target_user_email
             FROM audit_logs al
             JOIN users u ON al.performed_by = u.id
             LEFT JOIN users target ON al.target_user_id = target.id
             ORDER BY al.created_at DESC
             LIMIT $limit"
        );
    }
}

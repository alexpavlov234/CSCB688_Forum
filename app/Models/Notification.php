<?php
namespace App\Models;
use App\Core\Model;

class Notification extends Model
{
    public function create($userId, $type, $referenceId, $message)
    {
        $stmt = $this->db->prepare("INSERT INTO notifications (user_id, type, reference_id, message) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$userId, $type, $referenceId, $message]);
    }

    public function getUserNotifications($userId)
    {
        $stmt = $this->db->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 50");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getUnreadCount($userId)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
        $stmt->execute([$userId]);
        return $stmt->fetchColumn();
    }

    public function markAsRead($id, $userId)
    {
        $stmt = $this->db->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?");
        return $stmt->execute([$id, $userId]);
    }

    public function markAllAsRead($userId)
    {
        $stmt = $this->db->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
        return $stmt->execute([$userId]);
    }
}

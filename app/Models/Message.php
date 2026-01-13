<?php
namespace App\Models;
use App\Core\Model;
use PDO;

class Message extends Model
{
    public function send($senderId, $receiverId, $subject, $content)
    {
        $stmt = $this->db->prepare("INSERT INTO messages (sender_id, receiver_id, subject, content) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$senderId, $receiverId, $subject, $content]);
    }

    public function getInbox($userId)
    {
        $sql = "SELECT m.*, u.username as sender_name 
                FROM messages m 
                JOIN users u ON m.sender_id = u.id 
                WHERE m.receiver_id = ? 
                ORDER BY m.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getSent($userId)
    {
        $sql = "SELECT m.*, u.username as receiver_name 
                FROM messages m 
                JOIN users u ON m.receiver_id = u.id 
                WHERE m.sender_id = ? 
                ORDER BY m.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM messages WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function markAsRead($id)
    {
        $stmt = $this->db->prepare("UPDATE messages SET is_read = 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }
}

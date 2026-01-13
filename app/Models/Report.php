<?php
namespace App\Models;
use App\Config\Database;
use PDO;

class Report
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function create($reporterId, $postId, $reportedUserId, $reason)
    {
        $stmt = $this->db->prepare("INSERT INTO reports (reporter_id, post_id, reported_user_id, reason) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$reporterId, $postId, $reportedUserId, $reason]);
    }

    public function getAll()
    {
        $sql = "SELECT r.*, 
                u1.username as reporter_name,
                u2.username as reported_user_name,
                p.content as post_content,
                t.id as topic_id,
                t.title as topic_title
                FROM reports r
                LEFT JOIN users u1 ON r.reporter_id = u1.id
                LEFT JOIN users u2 ON r.reported_user_id = u2.id
                LEFT JOIN posts p ON r.post_id = p.id
                LEFT JOIN topics t ON p.topic_id = t.id
                ORDER BY r.status = 'pending' DESC, r.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getPendingCount()
    {
        return $this->db->query("SELECT COUNT(*) FROM reports WHERE status = 'pending'")->fetchColumn();
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM reports WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function updateStatus($id, $status)
    {
        $stmt = $this->db->prepare("UPDATE reports SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM reports WHERE id = ?");
        return $stmt->execute([$id]);
    }
}

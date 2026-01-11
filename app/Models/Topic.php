<?php
namespace App\Models;
use App\Config\Database;

class Topic {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getByCategoryId($categoryId) {
        $sql = "SELECT t.*, u.username, 
                (SELECT COUNT(*) FROM posts WHERE topic_id = t.id) as reply_count,
                (SELECT created_at FROM posts WHERE topic_id = t.id ORDER BY created_at DESC LIMIT 1) as last_activity
                FROM topics t
                JOIN users u ON t.user_id = u.id
                WHERE t.category_id = ?
                ORDER BY last_activity DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$categoryId]);
        return $stmt->fetchAll();
    }

    public function create($categoryId, $userId, $title) {
        $stmt = $this->db->prepare("INSERT INTO topics (category_id, user_id, title) VALUES (?, ?, ?)");
        $stmt->execute([$categoryId, $userId, $title]);
        return $this->db->lastInsertId();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT t.*, c.title as category_name FROM topics t JOIN categories c ON t.category_id = c.id WHERE t.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function lock($id) {
        $stmt = $this->db->prepare("UPDATE topics SET is_locked = 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }
}

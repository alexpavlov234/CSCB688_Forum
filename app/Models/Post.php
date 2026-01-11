<?php
namespace App\Models;
use App\Config\Database;

class Post {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getByTopicId($topicId) {
        $sql = "SELECT p.*, u.username, u.avatar, u.role 
                FROM posts p
                JOIN users u ON p.user_id = u.id
                WHERE p.topic_id = ?
                ORDER BY p.created_at ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$topicId]);
        return $stmt->fetchAll();
    }

    public function create($topicId, $userId, $content) {
        $stmt = $this->db->prepare("INSERT INTO posts (topic_id, user_id, content) VALUES (?, ?, ?)");
        return $stmt->execute([$topicId, $userId, $content]);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM posts WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function update($id, $content) {
        $stmt = $this->db->prepare("UPDATE posts SET content = ? WHERE id = ?");
        return $stmt->execute([$content, $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM posts WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getTotalCount() {
        return $this->db->query("SELECT COUNT(*) FROM posts")->fetchColumn();
    }
}
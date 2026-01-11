<?php
namespace App\Models;
use App\Config\Database;

class Category {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll() {
        $sql = "SELECT c.*, 
                (SELECT COUNT(*) FROM topics WHERE category_id = c.id) as topic_count,
                (SELECT created_at FROM posts 
                 WHERE topic_id IN (SELECT id FROM topics WHERE category_id = c.id) 
                 ORDER BY created_at DESC LIMIT 1) as last_post_date
                FROM categories c 
                ORDER BY c.sort_order ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($title, $description, $sortOrder) {
        $stmt = $this->db->prepare("INSERT INTO categories (title, description, sort_order) VALUES (?, ?, ?)");
        return $stmt->execute([$title, $description, $sortOrder]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function update($id, $title, $description, $sortOrder) {
        $stmt = $this->db->prepare("UPDATE categories SET title = ?, description = ?, sort_order = ? WHERE id = ?");
        return $stmt->execute([$title, $description, $sortOrder, $id]);
    }
}
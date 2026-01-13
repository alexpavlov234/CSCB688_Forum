<?php
namespace App\Models;
use App\Config\Database;

class Topic
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getByCategoryId($categoryId)
    {
        $sql = "SELECT t.*, u.username, 
                (SELECT COUNT(*) FROM posts WHERE topic_id = t.id) as reply_count,
                (SELECT created_at FROM posts WHERE topic_id = t.id ORDER BY created_at DESC LIMIT 1) as last_activity
                FROM topics t
                JOIN users u ON t.user_id = u.id
                WHERE t.category_id = ?
                ORDER BY t.is_pinned DESC, last_activity DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$categoryId]);
        return $stmt->fetchAll();
    }

    public function create($categoryId, $userId, $title)
    {
        $stmt = $this->db->prepare("INSERT INTO topics (category_id, user_id, title) VALUES (?, ?, ?)");
        $stmt->execute([$categoryId, $userId, $title]);
        return $this->db->lastInsertId();
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT t.*, c.title as category_name FROM topics t JOIN categories c ON t.category_id = c.id WHERE t.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function lock($id)
    {
        $stmt = $this->db->prepare("UPDATE topics SET is_locked = 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function unlock($id)
    {
        $stmt = $this->db->prepare("UPDATE topics SET is_locked = 0 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function update($id, $title)
    {
        $stmt = $this->db->prepare("UPDATE topics SET title = ? WHERE id = ?");
        return $stmt->execute([$title, $id]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM topics WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function search($query)
    {
        $sql = "SELECT t.*, u.username, c.title as category_name,
                (SELECT COUNT(*) FROM posts WHERE topic_id = t.id) as reply_count
                FROM topics t
                JOIN users u ON t.user_id = u.id
                JOIN categories c ON t.category_id = c.id
                WHERE t.title LIKE ?
                ORDER BY t.is_pinned DESC, t.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['%' . $query . '%']);
        return $stmt->fetchAll();
    }

    public function getAllAdmin()
    {
        $sql = "SELECT t.*, u.username, c.title as category_name,
                (SELECT COUNT(*) FROM posts WHERE topic_id = t.id) as reply_count
                FROM topics t
                JOIN users u ON t.user_id = u.id
                JOIN categories c ON t.category_id = c.id
                ORDER BY t.is_pinned DESC, t.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getTotalCount()
    {
        return $this->db->query("SELECT COUNT(*) FROM topics")->fetchColumn();
    }

    // === PIN FUNCTIONALITY ===

    public function pin($id)
    {
        $stmt = $this->db->prepare("UPDATE topics SET is_pinned = 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function unpin($id)
    {
        $stmt = $this->db->prepare("UPDATE topics SET is_pinned = 0 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // === VIEW COUNT FUNCTIONALITY ===

    public function incrementViewCount($id)
    {
        $stmt = $this->db->prepare("UPDATE topics SET view_count = view_count + 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getByCategoryIdPaginated($categoryId, $page = 1, $perPage = 10)
    {
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT t.*, u.username, 
                (SELECT COUNT(*) FROM posts WHERE topic_id = t.id) as reply_count,
                (SELECT created_at FROM posts WHERE topic_id = t.id ORDER BY created_at DESC LIMIT 1) as last_activity
                FROM topics t
                JOIN users u ON t.user_id = u.id
                WHERE t.category_id = ?
                ORDER BY t.is_pinned DESC, last_activity DESC
                LIMIT ? OFFSET ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $categoryId, \PDO::PARAM_INT);
        $stmt->bindValue(2, $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(3, $offset, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getCountByCategoryId($categoryId)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM topics WHERE category_id = ?");
        $stmt->execute([$categoryId]);
        return $stmt->fetchColumn();
    }
}

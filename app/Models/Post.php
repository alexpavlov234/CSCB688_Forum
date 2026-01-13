<?php
namespace App\Models;
use App\Config\Database;
use PDO;

class Post
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getByTopicId($topicId)
    {
        $sql = "SELECT p.*, u.username, u.avatar, u.role, u.signature,
                (SELECT COUNT(*) FROM post_likes WHERE post_id = p.id) as like_count
                FROM posts p
                JOIN users u ON p.user_id = u.id
                WHERE p.topic_id = ?
                ORDER BY p.created_at ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$topicId]);
        return $stmt->fetchAll();
    }

    public function create($topicId, $userId, $content)
    {
        $stmt = $this->db->prepare("INSERT INTO posts (topic_id, user_id, content) VALUES (?, ?, ?)");
        return $stmt->execute([$topicId, $userId, $content]);
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM posts WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function update($id, $content)
    {
        $stmt = $this->db->prepare("UPDATE posts SET content = ?, updated_at = NOW() WHERE id = ?");
        return $stmt->execute([$content, $id]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM posts WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getTotalCount()
    {
        return $this->db->query("SELECT COUNT(*) FROM posts")->fetchColumn();
    }

    // === LIKES FUNCTIONALITY ===

    public function like($postId, $userId)
    {
        $stmt = $this->db->prepare("INSERT IGNORE INTO post_likes (post_id, user_id) VALUES (?, ?)");
        return $stmt->execute([$postId, $userId]);
    }

    public function unlike($postId, $userId)
    {
        $stmt = $this->db->prepare("DELETE FROM post_likes WHERE post_id = ? AND user_id = ?");
        return $stmt->execute([$postId, $userId]);
    }

    public function getLikeCount($postId)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM post_likes WHERE post_id = ?");
        $stmt->execute([$postId]);
        return $stmt->fetchColumn();
    }

    public function isLikedByUser($postId, $userId)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM post_likes WHERE post_id = ? AND user_id = ?");
        $stmt->execute([$postId, $userId]);
        return $stmt->fetchColumn() > 0;
    }

    public function getLikedPostIds($topicId, $userId)
    {
        $stmt = $this->db->prepare("
            SELECT pl.post_id FROM post_likes pl
            JOIN posts p ON pl.post_id = p.id
            WHERE p.topic_id = ? AND pl.user_id = ?
        ");
        $stmt->execute([$topicId, $userId]);
        return array_column($stmt->fetchAll(), 'post_id');
    }

    public function getByTopicIdPaginated($topicId, $page = 1, $perPage = 15)
    {
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT p.*, u.username, u.avatar, u.role, u.signature,
                (SELECT COUNT(*) FROM post_likes WHERE post_id = p.id) as like_count
                FROM posts p
                JOIN users u ON p.user_id = u.id
                WHERE p.topic_id = ?
                ORDER BY p.created_at ASC
                LIMIT ? OFFSET ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $topicId, PDO::PARAM_INT);
        $stmt->bindValue(2, $perPage, PDO::PARAM_INT);
        $stmt->bindValue(3, $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getCountByTopicId($topicId)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM posts WHERE topic_id = ?");
        $stmt->execute([$topicId]);
        return $stmt->fetchColumn();
    }
}
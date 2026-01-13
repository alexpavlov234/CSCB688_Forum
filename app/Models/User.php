<?php
namespace App\Models;
use App\Core\Model;
use PDO;

class User extends Model
{
    // Constructor removed as it is handled by parent

    public function create($username, $email, $password)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        return $stmt->execute([$username, $email, $hash]);
    }

    public function findByEmail($email)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function findByUsername($username)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    public function getAll()
    {
        return $this->db->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
    }

    public function toggleBlock($id, $status)
    {
        $stmt = $this->db->prepare("UPDATE users SET is_blocked = ? WHERE id = ? AND role != 'admin'");
        return $stmt->execute([$status, $id]);
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT id, username, email, role, avatar, signature, created_at, is_blocked FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function updateSignature($id, $signature)
    {
        $stmt = $this->db->prepare("UPDATE users SET signature = ? WHERE id = ?");
        return $stmt->execute([$signature, $id]);
    }

    public function getUserStats($userId)
    {
        $stmt = $this->db->prepare("
            SELECT 
                (SELECT COUNT(*) FROM topics WHERE user_id = ?) as topics_count,
                (SELECT COUNT(*) FROM posts WHERE user_id = ?) as posts_count
        ");
        $stmt->execute([$userId, $userId]);
        return $stmt->fetch();
    }

    public function getRecentPosts($userId, $limit = 5)
    {
        $stmt = $this->db->prepare("
            SELECT p.*, t.title as topic_title 
            FROM posts p 
            JOIN topics t ON p.topic_id = t.id 
            WHERE p.user_id = ? 
            ORDER BY p.created_at DESC 
            LIMIT ?
        ");
        $stmt->bindValue(1, $userId, PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getTotalCount()
    {
        return $this->db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    }

    public function changeRole($id, $role)
    {
        $stmt = $this->db->prepare("UPDATE users SET role = ? WHERE id = ?");
        return $stmt->execute([$role, $id]);
    }

    public function updateProfile($id, $username, $email, $signature)
    {
        $stmt = $this->db->prepare("UPDATE users SET username = ?, email = ?, signature = ? WHERE id = ?");
        return $stmt->execute([$username, $email, $signature, $id]);
    }

    public function updatePassword($id, $hash)
    {
        $stmt = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
        return $stmt->execute([$hash, $id]);
    }
}
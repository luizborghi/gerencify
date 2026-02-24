<?php
class Notification {
    private $conn;
    private $table = 'notifications';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll($userId = null) {
        $query = "
            SELECT * FROM {$this->table}
        ";
        if ($userId) {
            $query .= " WHERE user_id = :user_id OR user_id IS NULL";
        }
        $query .= " ORDER BY created_at DESC LIMIT 50";
        
        $stmt = $this->conn->prepare($query);
        if ($userId) {
            $stmt->bindParam(':user_id', $userId);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUnreadCount($userId = null) {
        $query = "
            SELECT COUNT(*) as count FROM {$this->table}
            WHERE is_read = 0
        ";
        if ($userId) {
            $query .= " AND (user_id = :user_id OR user_id IS NULL)";
        }
        
        $stmt = $this->conn->prepare($query);
        if ($userId) {
            $stmt->bindParam(':user_id', $userId);
        }
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)($result['count'] ?? 0);
    }

    public function create($data) {
        $query = "INSERT INTO {$this->table} (user_id, type, title, message) 
                  VALUES (:user_id, :type, :title, :message)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $data['user_id']);
        $stmt->bindParam(':type', $data['type']);
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':message', $data['message']);
        return $stmt->execute();
    }

    public function markAsRead($id) {
        $query = "UPDATE {$this->table} SET is_read = 1 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function markAllAsRead($userId = null) {
        $query = "UPDATE {$this->table} SET is_read = 1 WHERE is_read = 0";
        if ($userId) {
            $query .= " AND (user_id = :user_id OR user_id IS NULL)";
        }
        $stmt = $this->conn->prepare($query);
        if ($userId) {
            $stmt->bindParam(':user_id', $userId);
        }
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function deleteAll($userId = null) {
        $query = "DELETE FROM {$this->table}";
        if ($userId) {
            $query .= " WHERE user_id = :user_id OR user_id IS NULL";
        }
        $stmt = $this->conn->prepare($query);
        if ($userId) {
            $stmt->bindParam(':user_id', $userId);
        }
        return $stmt->execute();
    }
}
?>

<?php
class Document {
    private $conn;
    private $table = 'documents';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "
            SELECT d.*, p.name as project_name 
            FROM {$this->table} d
            LEFT JOIN projects p ON p.id = d.project_id
            ORDER BY d.created_at DESC
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "
            SELECT d.*, p.name as project_name 
            FROM {$this->table} d
            LEFT JOIN projects p ON p.id = d.project_id
            WHERE d.id = :id
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO {$this->table} (name, project_id, type, file_path, file_size, uploaded_by) 
                  VALUES (:name, :project_id, :type, :file_path, :file_size, :uploaded_by)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':project_id', $data['project_id']);
        $stmt->bindParam(':type', $data['type']);
        $stmt->bindParam(':file_path', $data['file_path']);
        $stmt->bindParam(':file_size', $data['file_size']);
        $stmt->bindParam(':uploaded_by', $data['uploaded_by']);
        return $stmt->execute();
    }

    public function delete($id) {
        // Primeiro buscar o arquivo para deletar do sistema de arquivos
        $doc = $this->getById($id);
        if ($doc && !empty($doc['file_path']) && file_exists($doc['file_path'])) {
            @unlink($doc['file_path']);
        }
        
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>

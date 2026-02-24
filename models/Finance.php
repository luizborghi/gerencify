<?php

class Finance
{
    private $conn;
    private $table = 'finances';

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getTotalsCurrentYear()
    {
        $query = "
            SELECT
                COALESCE(SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END), 0) AS total_recebido,
                COALESCE(SUM(CASE WHEN status = 'pending' THEN amount ELSE 0 END), 0) AS total_a_receber
            FROM {$this->table}
            WHERE YEAR(date) = YEAR(CURRENT_DATE)
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: ['total_recebido' => 0, 'total_a_receber' => 0];
    }

    public function getLatest($limit = 20)
    {
        $query = "
            SELECT f.*, p.name AS project_name
            FROM {$this->table} f
            LEFT JOIN projects p ON p.id = f.project_id
            ORDER BY f.date DESC, f.id DESC
            LIMIT :limit
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $query = "
            SELECT f.*, p.name AS project_name
            FROM {$this->table} f
            LEFT JOIN projects p ON p.id = f.project_id
            WHERE f.id = :id
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $query = "INSERT INTO {$this->table} (project_id, amount, type, description, date, status)
                  VALUES (:project_id, :amount, :type, :description, :date, :status)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':project_id', $data['project_id']);
        $stmt->bindParam(':amount', $data['amount']);
        $stmt->bindParam(':type', $data['type']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':date', $data['date']);
        $stmt->bindParam(':status', $data['status']);
        return $stmt->execute();
    }

    public function update($id, $data)
    {
        $query = "UPDATE {$this->table}
                  SET project_id = :project_id,
                      amount = :amount,
                      type = :type,
                      description = :description,
                      date = :date,
                      status = :status
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':project_id', $data['project_id']);
        $stmt->bindParam(':amount', $data['amount']);
        $stmt->bindParam(':type', $data['type']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':date', $data['date']);
        $stmt->bindParam(':status', $data['status']);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}

?>

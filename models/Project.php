<?php
class Project {
    private $conn;
    private $table = 'projects';

    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function getYearRevenue() {
        $sql = "
            SELECT SUM(amount) as total
            FROM projects
            WHERE YEAR(created_at) = YEAR(CURDATE())
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    }

    public function getAll() {
        $query = "
            SELECT p.*, c.name as client_name,
            COALESCE((SELECT SUM(amount) FROM finances WHERE project_id = p.id AND status = 'paid'), 0) as total_received
            FROM {$this->table} p
            LEFT JOIN clients c ON p.client_id = c.id
            ORDER BY p.created_at DESC
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "
            SELECT p.*, c.name as client_name 
            FROM {$this->table} p
            LEFT JOIN clients c ON p.client_id = c.id
            WHERE p.id = :id
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getMembers($project_id) {
        $query = "
            SELECT u.id, u.name, u.avatar
            FROM users u
            INNER JOIN project_members pm ON u.id = pm.user_id
            WHERE pm.project_id = :project_id
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':project_id', $project_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO {$this->table} (name, code, client_id, status, deadline, value, moeda, manager_id, inspector_id) 
                  VALUES (:name, :code, :client_id, :status, :deadline, :value, :moeda, :manager_id, :inspector_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':code', $data['code']);
        $stmt->bindParam(':client_id', $data['client_id']);
        $stmt->bindParam(':status', $data['status']);
        $stmt->bindParam(':deadline', $data['deadline']);
        $stmt->bindParam(':value', $data['value']);
        $stmt->bindParam(':moeda', $data['moeda']);
        $stmt->bindParam(':manager_id', $data['manager_id']);
        $stmt->bindParam(':inspector_id', $data['inspector_id']);
        return $stmt->execute();
    }

    public function getNextCode() {
        $year2Digits = date('y'); // Ex: 25 para 2025
        $prefix = "R" . $year2Digits; // Ex: R25
        
        $query = "SELECT code FROM {$this->table} WHERE code LIKE :prefix ORDER BY code DESC LIMIT 1";
        $prefixLike = $prefix . "%";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':prefix', $prefixLike);
        $stmt->execute();
        $last = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($last) {
            // Remove o prefixo (ex: R25) e pega o restante como número
            $currentSeqStr = str_replace($prefix, '', $last['code']);
            $seq = (int)$currentSeqStr;
            $nextSeq = str_pad($seq + 1, 2, '0', STR_PAD_LEFT);
        } else {
            $nextSeq = '01';
        }

        return $prefix . $nextSeq;
    }

    public function update($id, $data) {
        $query = "UPDATE {$this->table} 
                  SET name = :name, code = :code, status = :status, progress = :progress, deadline = :deadline, value = :value, moeda = :moeda, manager_id = :manager_id, inspector_id = :inspector_id
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':code', $data['code']);
        $stmt->bindParam(':status', $data['status']);
        $stmt->bindParam(':progress', $data['progress']);
        $stmt->bindParam(':deadline', $data['deadline']);
        $stmt->bindParam(':value', $data['value']);
        $stmt->bindParam(':moeda', $data['moeda']);
        $stmt->bindParam(':manager_id', $data['manager_id']);
        $stmt->bindParam(':inspector_id', $data['inspector_id']);
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function getStats() {
        $stats = [];
        
        // Total de projetos ativos
        $query = "SELECT COUNT(*) as total FROM {$this->table} WHERE status != 'concluido'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['active_projects'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // Receita do mês
        $query = "SELECT SUM(amount) as total FROM finances 
                  WHERE type = 'receita' AND MONTH(date) = MONTH(CURRENT_DATE)";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['monthly_revenue'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

        // Clientes ativos
        $query = "SELECT COUNT(DISTINCT client_id) as total FROM {$this->table}";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['active_clients'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // Projetos por status
        $query = "SELECT status, COUNT(*) as count FROM {$this->table} GROUP BY status";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['by_status'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $stats;
    }

    public function getRevenueChart($months = 6) {
        $query = "
            SELECT 
                DATE_FORMAT(date, '%Y-%m') as month,
                SUM(amount) as total
            FROM finances
            WHERE type = 'receita' AND date >= DATE_SUB(CURRENT_DATE, INTERVAL :months MONTH)
            GROUP BY month
            ORDER BY month ASC
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':months', $months);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

<?php
// models/Orcamento.php - Classe para Gerenciamento de Orçamentos

class Orcamento {
    private $conn;
    private $table = "orcamentos";

    public $id;
    public $codigo;
    public $percentual_go;
    public $percentual_get;
    public $leb_tipo;
    public $percentual_leb;
    public $valor_leb_a;
    public $valor_leb_b;
    public $descricao;
    public $empresa;
    public $estado;
    public $moeda;
    public $valor_orcamento;
    public $status_orc;
    public $data_criacao;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Criar novo orçamento
    public function criar($dados) {
        $query = "INSERT INTO " . $this->table . " 
                  (codigo, percentual_go, percentual_get, leb_tipo, percentual_leb, valor_leb_a, valor_leb_b, descricao, empresa, estado, moeda, valor_orcamento, status_orc) 
                  VALUES 
                  (:codigo, :percentual_go, :percentual_get, :leb_tipo, :percentual_leb, :valor_leb_a, :valor_leb_b, :descricao, :empresa, :estado, :moeda, :valor_orcamento, :status_orc)";

        $stmt = $this->conn->prepare($query);

        // Bind dos parâmetros
        $stmt->bindParam(':codigo', $dados['codigo']);
        $stmt->bindParam(':percentual_go', $dados['percentual_go']);
        $stmt->bindParam(':percentual_get', $dados['percentual_get']);
        $stmt->bindParam(':leb_tipo', $dados['leb_tipo']);
        $stmt->bindParam(':percentual_leb', $dados['percentual_leb']);
        $stmt->bindParam(':valor_leb_a', $dados['valor_leb_a']);
        $stmt->bindParam(':valor_leb_b', $dados['valor_leb_b']);
        $stmt->bindParam(':descricao', $dados['descricao']);
        $stmt->bindParam(':empresa', $dados['empresa']);
        $stmt->bindParam(':estado', $dados['estado']);
        $stmt->bindParam(':moeda', $dados['moeda']);
        $stmt->bindParam(':valor_orcamento', $dados['valor_orcamento']);
        $stmt->bindParam(':status_orc', $dados['status_orc']);

        return $stmt->execute();
    }

    // Listar orçamentos com filtros
    public function listar($filtros = []) {
        $query = "SELECT * FROM " . $this->table . " WHERE 1=1";
        
        if (isset($filtros['estado']) && !empty($filtros['estado'])) {
            $query .= " AND estado = :estado";
        }
        if (isset($filtros['status_orc']) && !empty($filtros['status_orc'])) {
            $query .= " AND status_orc = :status_orc";
        }

        $query .= " ORDER BY data_criacao DESC";

        $stmt = $this->conn->prepare($query);

        if (isset($filtros['estado']) && !empty($filtros['estado'])) {
            $stmt->bindParam(':estado', $filtros['estado']);
        }
        if (isset($filtros['status_orc']) && !empty($filtros['status_orc'])) {
            $stmt->bindParam(':status_orc', $filtros['status_orc']);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Buscar único orçamento
    public function buscarPorId($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        return $this->buscarPorId($id);
    }

    // Atualizar orçamento
    public function atualizar($dados) {
        $query = "UPDATE " . $this->table . " SET 
                  codigo = :codigo,
                  percentual_go = :percentual_go,
                  percentual_get = :percentual_get,
                  leb_tipo = :leb_tipo,
                  percentual_leb = :percentual_leb,
                  valor_leb_a = :valor_leb_a,
                  valor_leb_b = :valor_leb_b,
                  descricao = :descricao,
                  empresa = :empresa,
                  estado = :estado,
                  moeda = :moeda,
                  valor_orcamento = :valor_orcamento,
                  status_orc = :status_orc
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $dados['id']);
        $stmt->bindParam(':codigo', $dados['codigo']);
        $stmt->bindParam(':percentual_go', $dados['percentual_go']);
        $stmt->bindParam(':percentual_get', $dados['percentual_get']);
        $stmt->bindParam(':leb_tipo', $dados['leb_tipo']);
        $stmt->bindParam(':percentual_leb', $dados['percentual_leb']);
        $stmt->bindParam(':valor_leb_a', $dados['valor_leb_a']);
        $stmt->bindParam(':valor_leb_b', $dados['valor_leb_b']);
        $stmt->bindParam(':descricao', $dados['descricao']);
        $stmt->bindParam(':empresa', $dados['empresa']);
        $stmt->bindParam(':estado', $dados['estado']);
        $stmt->bindParam(':moeda', $dados['moeda']);
        $stmt->bindParam(':valor_orcamento', $dados['valor_orcamento']);
        $stmt->bindParam(':status_orc', $dados['status_orc']);

        return $stmt->execute();
    }

    // Deletar orçamento
    public function deletar($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    // Estatísticas para o Dashboard
    public function estatisticas() {
        $stats = [];

        // Totais por Moeda
        $query = "SELECT moeda, SUM(valor_orcamento) as total, COUNT(*) as quantidade 
                  FROM " . $this->table . " 
                  GROUP BY moeda";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['por_moeda'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Total Orçado (Geral - Apenas para contagem)
        $query = "SELECT COUNT(*) as total_orcamentos FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $stats['total_orcamentos'] = $result['total_orcamentos'] ?? 0;

        // Total LEB A por Moeda
        $query = "SELECT moeda, SUM(valor_leb_a) as total FROM " . $this->table . " WHERE valor_leb_a IS NOT NULL GROUP BY moeda";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['leb_a_por_moeda'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Total LEB B por Moeda
        $query = "SELECT moeda, SUM(valor_leb_b) as total FROM " . $this->table . " WHERE valor_leb_b IS NOT NULL GROUP BY moeda";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['leb_b_por_moeda'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Por estado
        $query = "SELECT estado, SUM(valor_orcamento) as total, COUNT(*) as quantidade, moeda 
                  FROM " . $this->table . " 
                  GROUP BY estado, moeda 
                  ORDER BY total DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['por_estado'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $stats;
    }

    // Validar dados do orçamento
    public function validar($dados) {
        $erros = [];

        // A validação estrita só se aplica se o status não for EM ANDAMENTO
        if (isset($dados['status_orc']) && $dados['status_orc'] !== 'EM ANDAMENTO') {
            if (empty($dados['codigo'])) {
                $erros[] = 'O campo "Código" é obrigatório.';
            }

            if (empty($dados['descricao'])) {
                $erros[] = 'O campo "Descrição" é obrigatório.';
            }

            if (empty($dados['empresa'])) {
                $erros[] = 'O campo "Empresa" é obrigatório.';
            }

            if (empty($dados['estado'])) {
                $erros[] = 'O campo "Estado" é obrigatório.';
            }

            if (empty($dados['moeda'])) {
                $erros[] = 'O campo "Moeda" é obrigatório.';
            }
            
            if (empty($dados['valor_orcamento']) || !is_numeric($dados['valor_orcamento']) || $dados['valor_orcamento'] <= 0) {
                $erros[] = 'O "Valor do Orçamento" deve ser maior que zero.';
            }
        } else {
            // Se for EM ANDAMENTO, apenas código e empresa são obrigatórios para identificar
            if (empty($dados['codigo'])) {
                $erros[] = 'O campo "Código" é obrigatório.';
            }
            if (empty($dados['empresa'])) {
                $erros[] = 'O campo "Empresa" é obrigatório.';
            }
        }

        return $erros;
    }

    // Gerar próximo código sequencial
    public function gerarProximoCodigo($pais_codigo = '55') {
        $ano = date('y'); // Ano atual com 2 dígitos (ex: 26)
        $prefixo = $pais_codigo . $ano . '-';
        
        // Buscar o último código com este prefixo
        $query = "SELECT codigo FROM " . $this->table . " 
                  WHERE codigo LIKE :prefixo 
                  ORDER BY codigo DESC LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $like_prefix = $prefixo . '%';
        $stmt->bindParam(':prefixo', $like_prefix);
        $stmt->execute();
        
        $ultimo = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($ultimo && isset($ultimo['codigo'])) {
            // Extrair o sequencial
            $partes = explode('-', $ultimo['codigo']);
            if (count($partes) == 2) {
                $sequencial = intval($partes[1]) + 1;
            } else {
                $sequencial = 1;
            }
        } else {
            $sequencial = 1;
        }
        
        // Formatar com 3 dígitos (ex: 001, 010, 100)
        return $prefixo . str_pad($sequencial, 3, '0', STR_PAD_LEFT);
    }
}
?>

<?php
require_once 'config/database.php';
require_once 'models/Database.php';

$database = new Database();
$db = $database->connect();

echo "Iniciando instalação do módulo RDO...\n";

// 1. Criar tabelas RDO
$sql = file_get_contents('sql/install_rdo.sql');
try {
    $db->exec($sql);
    echo "Tabelas RDO criadas com sucesso.\n";
} catch (PDOException $e) {
    echo "Erro ao criar tabelas RDO: " . $e->getMessage() . "\n";
}

// 1.1 Criar tabela rdo_historico (adicionado posteriormente)
try {
    $sql_historico = "
    CREATE TABLE IF NOT EXISTS rdo_historico (
        id INT AUTO_INCREMENT PRIMARY KEY,
        rdo_id INT NOT NULL,
        user_id INT NOT NULL,
        acao TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (rdo_id) REFERENCES rdos(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id)
    );
    ";
    $db->exec($sql_historico);
    echo "Tabela rdo_historico criada com sucesso.\n";
} catch (PDOException $e) {
    echo "Erro ao criar tabela rdo_historico: " . $e->getMessage() . "\n";
}

// 1.2 Adicionar coluna detalhes na tabela rdo_historico
try {
    $check = $db->query("SHOW COLUMNS FROM rdo_historico LIKE 'detalhes'");
    if ($check->rowCount() == 0) {
        $db->exec("ALTER TABLE rdo_historico ADD COLUMN detalhes TEXT DEFAULT NULL");
        echo "Coluna 'detalhes' adicionada em rdo_historico.\n";
    } else {
        echo "Coluna 'detalhes' já existe em rdo_historico.\n";
    }
} catch (PDOException $e) {
    echo "Erro ao adicionar coluna 'detalhes' em rdo_historico: " . $e->getMessage() . "\n";
}

// 2. Adicionar colunas na tabela projects
$columnsToAdd = [
    'code' => "VARCHAR(50) DEFAULT NULL",
    'address' => "TEXT DEFAULT NULL",
    'start_date' => "DATE DEFAULT NULL",
    'expected_end_date' => "DATE DEFAULT NULL",
    'manager_id' => "INT DEFAULT NULL",
    'inspector_id' => "INT DEFAULT NULL"
];

foreach ($columnsToAdd as $col => $def) {
    try {
        $check = $db->query("SHOW COLUMNS FROM projects LIKE '$col'");
        if ($check->rowCount() == 0) {
            $db->exec("ALTER TABLE projects ADD COLUMN $col $def");
            echo "Coluna '$col' adicionada em projects.\n";
        } else {
            echo "Coluna '$col' já existe em projects.\n";
        }
    } catch (PDOException $e) {
        echo "Erro ao adicionar coluna '$col': " . $e->getMessage() . "\n";
    }
}

// 3. Adicionar coluna role na tabela users
try {
    $check = $db->query("SHOW COLUMNS FROM users LIKE 'role'");
    if ($check->rowCount() == 0) {
        $db->exec("ALTER TABLE users ADD COLUMN role ENUM('admin', 'engenheiro', 'fiscal', 'operacional') DEFAULT 'admin'");
        echo "Coluna 'role' adicionada em users.\n";
    } else {
        echo "Coluna 'role' já existe em users.\n";
    }
} catch (PDOException $e) {
    echo "Erro ao adicionar coluna 'role' em users: " . $e->getMessage() . "\n";
}

echo "Instalação concluída!\n";
// 4. Ajustar tabela rdos para aprovação em duas etapas
try {
    // Garantir valores do ENUM status
    $col = $db->query("SHOW COLUMNS FROM rdos LIKE 'status'");
    if ($col && $row = $col->fetch(PDO::FETCH_ASSOC)) {
        $type = strtolower($row['Type'] ?? '');
        if (strpos($type, "aprovado_eng") === false) {
            $db->exec("ALTER TABLE rdos MODIFY COLUMN status ENUM('rascunho','enviado','aprovado_eng','aprovado','rejeitado') DEFAULT 'rascunho'");
            echo "Coluna 'status' atualizada em rdos para incluir 'aprovado_eng'.\n";
        } else {
            echo "Coluna 'status' já inclui 'aprovado_eng'.\n";
        }
    }

    // Adicionar colunas de aprovação do engenheiro
    $checks = [
        'aprovado_eng_por' => "INT DEFAULT NULL",
        'data_aprovacao_eng' => "DATETIME DEFAULT NULL",
        'assinatura_aprovador_eng' => "VARCHAR(128) DEFAULT NULL"
    ];
    foreach ($checks as $colName => $def) {
        $check = $db->query("SHOW COLUMNS FROM rdos LIKE '{$colName}'");
        if ($check->rowCount() == 0) {
            $db->exec("ALTER TABLE rdos ADD COLUMN {$colName} {$def}");
            echo "Coluna '{$colName}' adicionada em rdos.\n";
        } else {
            echo "Coluna '{$colName}' já existe em rdos.\n";
        }
    }
} catch (PDOException $e) {
    echo "Erro ao ajustar tabela rdos: " . $e->getMessage() . "\n";
}
// 5. Adicionar colunas em project_members para informações do membro no projeto
try {
    $checkRole = $db->query("SHOW COLUMNS FROM project_members LIKE 'role_label'");
    if ($checkRole->rowCount() == 0) {
        $db->exec("ALTER TABLE project_members ADD COLUMN role_label ENUM('Equipe','Gestor','Fiscal') DEFAULT 'Equipe'");
        echo "Coluna 'role_label' adicionada em project_members.\n";
    } else {
        echo "Coluna 'role_label' já existe em project_members.\n";
    }
} catch (PDOException $e) {
    echo "Erro ao adicionar coluna 'role_label' em project_members: " . $e->getMessage() . "\n";
}

try {
    $checkJob = $db->query("SHOW COLUMNS FROM project_members LIKE 'job_title'");
    if ($checkJob->rowCount() == 0) {
        $db->exec("ALTER TABLE project_members ADD COLUMN job_title VARCHAR(100) DEFAULT NULL");
        echo "Coluna 'job_title' adicionada em project_members.\n";
    } else {
        echo "Coluna 'job_title' já existe em project_members.\n";
    }
} catch (PDOException $e) {
    echo "Erro ao adicionar coluna 'job_title' em project_members: " . $e->getMessage() . "\n";
}
?>

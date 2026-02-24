<?php

// Configurações de Upload
if (!defined('UPLOAD_DIR')) {
    define('UPLOAD_DIR', __DIR__ . '/../uploads/');
}
if (!defined('MAX_FILE_SIZE')) {
    define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
}
if (!defined('SITE_NAME')) {
    define('SITE_NAME', 'Gerencify');
}

// Garante que as colunas de assinatura existam na tabela rdos
function ensureAssinaturaColumns($db) {
    try {
        $columns = [
            'assinatura_criador', 'assinatura_criador_at',
            'assinatura_aprovador', 'assinatura_aprovador_at',
            'aprovado_eng_por', 'data_aprovacao_eng', 'assinatura_aprovador_eng'
        ];
        $existing = [];
        foreach ($columns as $col) {
            $stmt = $db->query("SHOW COLUMNS FROM rdos LIKE '" . $col . "'");
            if ($stmt && $stmt->rowCount() > 0) {
                $existing[$col] = true;
            }
        }
        $toAdd = array_diff($columns, array_keys($existing));
        if (!empty($toAdd)) {
            $alterParts = [];
            foreach ($toAdd as $col) {
                if (substr($col, -3) === '_at') {
                    $alterParts[] = "ADD COLUMN $col DATETIME NULL";
                } elseif (strpos($col, 'data_aprovacao') === 0) {
                    $alterParts[] = "ADD COLUMN $col DATETIME NULL";
                } else {
                    $alterParts[] = "ADD COLUMN $col VARCHAR(128) NULL";
                }
            }
            $sql = 'ALTER TABLE rdos ' . implode(', ', $alterParts);
            $db->exec($sql);
        }
    } catch (Exception $e) {
    }
}

// Função para retornar JSON
function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Função para sanitizar entrada
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Função para formatar data brasileira
function formatarDataBR($data) {
    if (empty($data)) return '';
    return date('d/m/Y', strtotime($data));
}

// Função para formatar data para MySQL
function formatarDataMySQL($data) {
    if (empty($data)) return null;
    $partes = explode('/', $data);
    if (count($partes) === 3) {
        return $partes[2] . '-' . $partes[1] . '-' . $partes[0];
    }
    return $data;
}

// Gera uma assinatura digital simples (token) para o usuário
function gerarAssinaturaDigital($usuario_id, $usuario_email = '') {
    try {
        $timestamp = time();
        $salt = bin2hex(random_bytes(16));
    } catch (Exception $e) {
        // Fallback se random_bytes não estiver disponível
        $timestamp = time();
        $salt = uniqid();
    }
    $payload = $usuario_id . '|' . strtolower(trim($usuario_email)) . '|' . $timestamp;
    $hash = hash('sha256', $payload . '|' . $salt);
    return 'SIG-' . $usuario_id . '-' . $timestamp . '-' . substr($hash, 0, 32);
}

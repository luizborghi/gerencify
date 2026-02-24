<?php
require_once '../config/database.php';
require_once '../models/Database.php';
require_once '../controllers/AuthController.php';
require_once '../helpers/RdoHelper.php';

AuthController::requireLogin();

$database = new Database();
$db = $database->connect();

// Últimos 7 dias
$labels = [];
$values = [];

for ($i = 6; $i >= 0; $i--) {
    $data = date('Y-m-d', strtotime("-$i days"));
    $labels[] = date('d/m', strtotime($data));
    
    $stmt = $db->prepare("SELECT COUNT(*) FROM rdos WHERE data_rdo = ?");
    $stmt->execute([$data]);
    $values[] = (int)$stmt->fetchColumn();
}

jsonResponse([
    'labels' => $labels,
    'values' => $values
]);
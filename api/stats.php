<?php
header('Content-Type: application/json');
session_start();

require_once '../config/database.php';
require_once '../models/Database.php';
require_once '../models/Project.php';
require_once '../controllers/AuthController.php';

if(!AuthController::isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Não autorizado']);
    exit();
}

$database = new Database();
$db = $database->connect();
$projectModel = new Project($db);

$action = $_GET['action'] ?? 'general';

switch($action) {
    case 'general':
        $stats = $projectModel->getStats();
        echo json_encode($stats);
        break;
        
    case 'revenue':
        $months = $_GET['months'] ?? 6;
        $revenue = $projectModel->getRevenueChart($months);
        echo json_encode($revenue);
        break;
        
    default:
        echo json_encode(['error' => 'Ação inválida']);
}
?>
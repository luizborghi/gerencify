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

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        if(isset($_GET['id'])) {
            $project = $projectModel->getById($_GET['id']);
            echo json_encode($project);
        } else {
            $projects = $projectModel->getAll();
            echo json_encode($projects);
        }
        break;
        
    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        $result = $projectModel->create($data);
        echo json_encode(['success' => $result]);
        break;
        
    case 'PUT':
        $data = json_decode(file_get_contents('php://input'), true);
        $result = $projectModel->update($_GET['id'], $data);
        echo json_encode(['success' => $result]);
        break;
        
    case 'DELETE':
        $result = $projectModel->delete($_GET['id']);
        echo json_encode(['success' => $result]);
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Método não permitido']);
}
?>
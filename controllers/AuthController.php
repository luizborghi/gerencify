<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $db;
    private $user;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
        $this->user = new User($this->db);
    }

    public function login($email, $password) {
        $result = $this->user->login($email, $password);
        
        if($result) {
            $_SESSION['user_id'] = $result['id'];
            $_SESSION['user_name'] = $result['name'];
            $_SESSION['user_email'] = $result['email'];
            $_SESSION['user_avatar'] = $result['avatar'];
            $_SESSION['user_role'] = $result['role'] ?? 'admin'; // Default to admin if not set
            $_SESSION['logged_in'] = true;
            return true;
        }
        return false;
    }

    public function logout() {
        session_destroy();
        header('Location: ../views/login.php');
        exit();
    }

    public static function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    public static function requireLogin() {
        if(!self::isLoggedIn()) {
            // Tenta redirecionar para a login page usando caminho absoluto se possível, ou relativo ajustado
            header('Location: /Gerencify_R02/views/login.php');
            exit();
        }
    }

    public static function hasRole($roles) {
        if (!isset($_SESSION['user_role'])) {
            return false;
        }

        if (is_array($roles)) {
            return in_array($_SESSION['user_role'], $roles);
        }

        return $_SESSION['user_role'] === $roles;
    }

    public static function requireRole($roles) {
        self::requireLogin();
        if (!self::hasRole($roles)) {
            header('Location: /Gerencify_R02/views/dashboard.php?error=acesso_negado');
            exit();
        }
    }
}
?>
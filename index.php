<?php
session_start();
require_once 'controllers/AuthController.php';

if(AuthController::isLoggedIn()) {
    header('Location: views/dashboard.php');
} else {
    header('Location: views/login.php');
}
exit();
?>
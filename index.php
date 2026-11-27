<?php
// index.php
require 'db.php';
require 'auth.php';

$action = $_GET['action'] ?? 'dashboard';

// --- LOGOUT ---
if ($action === 'logout') { logout(); }

// --- VISTA LOGIN ---
if (!isset($_SESSION['user_id'])) {
    $error = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = trim($_POST['email'] ?? '');
        $pass  = trim($_POST['password'] ?? '');
        
        if (login($pdo, $email, $pass)) {
            header('Location: index.php'); 
            exit;
        } else {
            $error = "Credenciales incorrectas. Verificá los datos.";
        }
    }
    include 'includes/header.php';
    include 'views/login.php';
    include 'includes/footer.php';
    exit;
}

// --- RUTAS PROTEGIDAS ---
requireLogin();

// Cargamos el diseño (Bootstrap) antes de la vista
include 'includes/header.php';
include 'includes/nav.php';

switch ($action) {
    case 'dashboard': include 'views/dashboard.php'; break;
    case 'carga':     include 'views/carga_datos.php'; break;
    case 'reportes':  include 'views/reportes.php'; break;
    default:          include 'views/dashboard.php'; break;
}

include 'includes/footer.php';
?>
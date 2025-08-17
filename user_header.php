<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require 'db.php';

// Verificar login y rol
if (!isset($_SESSION['username']) || $_SESSION['rol'] !== 'usuario') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel de Usuario</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    display: flex;
}
#sidebar {
    min-width: 250px;
    max-width: 250px;
    background: #343a40;
    color: white;
    height: 100vh;
}
#sidebar .nav-link {
    color: white;
}
#sidebar .nav-link.active {
    background: #495057;
}
#content {
    flex: 1;
    padding: 20px;
}
</style>
</head>
<body>

<!-- Sidebar -->
<div id="sidebar" class="d-flex flex-column p-3">
    <h4 class="mb-4">👤 <?= htmlspecialchars($_SESSION['username']) ?></h4>
    <ul class="nav nav-pills flex-column mb-auto">
        <li><a href="profile.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : '' ?>">📄 Perfil</a></li>
        <li><a href="edit_profile.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'edit_profile.php' ? 'active' : '' ?>">✏ Editar Datos</a></li>
        <li><a href="change_password.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'change_password.php' ? 'active' : '' ?>">🔒 Cambiar Contraseña</a></li>
        <li><a href="logout.php" class="nav-link text-danger">🚪 Cerrar Sesión</a></li>
    </ul>
</div>

<!-- Contenido -->
<div id="content">
    <div id="section-content">
        <?php include 'profile.php'; ?>
    </div>

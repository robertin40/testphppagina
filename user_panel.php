<?php
session_start();
require 'db.php';

if (!isset($_SESSION['username']) || 
   ($_SESSION['rol'] !== 'cliente' && $_SESSION['rol'] !== 'editor')) {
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
    <!--<h4 class="mb-4">👤 Usuario</h4>-->
    <h4 class="mb-4">👤 Usuario:  <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : "Invitado"; ?></h4>

    <ul class="nav nav-pills flex-column mb-auto">
        <li><a href="#" class="nav-link active" data-section="profile.php">📄 Perfil</a></li>
        <li><a href="#" class="nav-link" data-section="edit_profile.php">✏ Editar Datos</a></li>
        <li><a href="#" class="nav-link" data-section="change_password.php">🔒 Cambiar Contraseña</a></li>
        <li><a href="logout.php" class="nav-link text-danger">🚪 Cerrar Sesión</a></li>
    </ul>
</div>

<!-- Contenido -->
<div id="content">
    <div id="section-content">
        <?php include 'profile.php'; ?>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).on('click', '.nav-link[data-section]', function(e) {
    e.preventDefault();
    $(".nav-link").removeClass("active");
    $(this).addClass("active");
    var section = $(this).data("section");
    $("#section-content").load(section);
});
</script>

</body>
</html>

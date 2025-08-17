<?php
require 'db.php';
session_start();
if ($_SESSION['rol'] !== 'admin') {
  header("Location: login.php");
  exit;
}
$resultado = $conn->query("SELECT * FROM productos");
$resultado2 = $conn->query("SELECT * FROM usuarios");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel de Administración</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
  <h2 class="mb-4">⚙️ Panel de Administración</h2>
  
  <div class="d-flex justify-content-between mb-3">
    <a href="logout.php" class="btn btn-danger">Cerrar sesión</a>
  </div>

  <!-- Menús desplegables -->
  <div class="accordion" id="accordionAdmin">
    
    <!-- Sección Productos -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingProductos">
        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseProductos" aria-expanded="true" aria-controls="collapseProductos">
          📦 Gestión de Productos
        </button>
      </h2>
      <div id="collapseProductos" class="accordion-collapse collapse show" aria-labelledby="headingProductos" data-bs-parent="#accordionAdmin">
        <div class="accordion-body">
          <a href="crud/insetar.php" class="btn btn-success mb-3">➕ Agregar producto</a>
          
          <table class="table table-bordered table-hover">
            <thead class="table-dark">
              <tr>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Imagen</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($producto = $resultado->fetch_assoc()) { ?>
                <tr>
                  <td><?= htmlspecialchars($producto['nombre']) ?></td>
                  <td><?= htmlspecialchars($producto['descripcion']) ?></td>
                  <td>$<?= number_format($producto['precio'], 2) ?></td>
                  <td>
                    <?php if ($producto['imagen']) { ?>
                      <img src="uploads/<?= htmlspecialchars($producto['imagen']) ?>" width="80">
                    <?php } ?>
                  </td>
                  <td>
                    <a href="crud/editar.php?id=<?= $producto['id'] ?>" class="btn btn-warning btn-sm">✏️ Editar</a>
                    <a href="crud/eliminar.php?id=<?= $producto['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro?')">🗑️ Eliminar</a>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Sección Usuarios -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingUsuarios">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseUsuarios" aria-expanded="false" aria-controls="collapseUsuarios">
          👤 Gestión de Usuarios
        </button>
      </h2>
      <div id="collapseUsuarios" class="accordion-collapse collapse" aria-labelledby="headingUsuarios" data-bs-parent="#accordionAdmin">
        <div class="accordion-body">
           <a href="crudusuario/insertar_usuario.php" class="btn btn-success mb-3">➕ Agregar Usuario</a>
          <table class="table table-bordered table-hover">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Usuario</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Password</th>
        <th>Rol</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($user = $resultado2->fetch_assoc()) { ?>
        <tr>
          <td><?= $user['id'] ?></td>
          <td><?= htmlspecialchars($user['username']) ?></td>
          <td><?= htmlspecialchars($user['email']) ?></td>
          <td><?= htmlspecialchars($user['phone']) ?></td>
          <td><?= htmlspecialchars($user['password']) ?></td>
            <td><?= $user['rol'] ?></td>
          <td>
            <a href="editar_usuario.php?id=<?= $user['id'] ?>" class="btn btn-warning btn-sm">✏️ Editar</a>
            <a href="eliminar_usuario.php?id=<?= $user['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que quieres eliminar este usuario?')">🗑️ Eliminar</a>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
          <a href="crud/usuarios.php" class="btn btn-primary">Ver Usuarios</a>
        </div>
      </div>
    </div>

    <!-- Sección Reportes -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingReportes">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseReportes" aria-expanded="false" aria-controls="collapseReportes">
          📊 Reportes
        </button>
      </h2>
      <div id="collapseReportes" class="accordion-collapse collapse" aria-labelledby="headingReportes" data-bs-parent="#accordionAdmin">
        <div class="accordion-body">
          <p>Aquí puedes generar y descargar reportes.</p>
          <a href="reportes.php" class="btn btn-info">Generar Reporte</a>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

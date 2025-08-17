<?php
require '../db.php';
session_start();
if ($_SESSION['rol'] !== 'admin') {
  header("Location: ../login.php");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'];
  $email = $_POST['email'];
  $rol = $_POST['rol'];
  $phone = $_POST['phone'];
  $password = $_POST['password'];

  // 🔒 Encriptar contraseña
  $passwordHash = password_hash($password, PASSWORD_DEFAULT);

  // Insertar usuario (sin estado)
  $stmt = $conn->prepare("INSERT INTO usuarios (username, email, password, phone, rol) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("sssss", $username, $email, $passwordHash, $phone, $rol);
  $stmt->execute();

  header("Location: ../admin_panel.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agregar Usuario</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <h2>➕ Agregar Usuario</h2>
  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Nombre de usuario</label>
      <input type="text" name="username" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Teléfono</label>
      <input type="text" name="phone" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Contraseña</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Rol</label>
      <select name="rol" class="form-select">
        <option value="admin">Admin</option>
        <option value="editor">Editor</option>
        <option value="cliente">Cliente</option>
      </select>
    </div>
    <button type="submit" class="btn btn-success">Guardar</button>
    <a href="../admin_panel.php" class="btn btn-secondary">Cancelar</a>
  </form>
</div>
</body>
</html>


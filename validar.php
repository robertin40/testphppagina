<?php
session_start();
require 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM usuarios WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {
  $usuario = $resultado->fetch_assoc();
  if (password_verify($password, $usuario['password'])) {
    $_SESSION['username'] = $usuario['username'];
    $_SESSION['rol'] = $usuario['rol'];
  $_SESSION['user_id'] = $usuario['id'];
    if ($usuario['rol'] == 'admin') {
      header("Location: admin_panel.php");
    } else {
      header("Location: user_panel.php");
    }
    exit;
  }
}

header("Location: login.php?error=Credenciales inválidas");

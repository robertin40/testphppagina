<?php
require '../db.php';

$id = $_GET['id'] ?? null;

if ($id) {
  // Primero obtenemos la imagen para borrarla del disco
  $stmt = $conn->prepare("SELECT imagen FROM productos WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $resultado = $stmt->get_result();
  $producto = $resultado->fetch_assoc();

  if ($producto && $producto['imagen']) {
    unlink('../uploads/' . $producto['imagen']); // eliminar la imagen
  }

  // Ahora borramos el producto de la base de datos
  $stmt = $conn->prepare("DELETE FROM productos WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
}

header("Location: ../admin_panel.php");
exit;
?>

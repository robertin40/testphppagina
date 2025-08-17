<?php
require '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nombre = $_POST['nombre'];
  $descripcion = $_POST['descripcion'];
  $precio = $_POST['precio'];

  $imagenNombre = '';
  if (!empty($_FILES['imagen']['name'])) {
    $imagenNombre = uniqid() . '_' . $_FILES['imagen']['name'];
    move_uploaded_file($_FILES['imagen']['tmp_name'], '../uploads/' . $imagenNombre);
  }

  $stmt = $conn->prepare("INSERT INTO productos (nombre, descripcion, precio, imagen) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("ssds", $nombre, $descripcion, $precio, $imagenNombre);
  $stmt->execute();

  header("Location: ../admin_panel.php"); // o donde tengas tu panel
  exit;
}
?>

<h2>Agregar Producto</h2>
<form method="POST" enctype="multipart/form-data">
  <input type="text" name="nombre" placeholder="Nombre" required><br>
  <textarea name="descripcion" placeholder="Descripción" required></textarea><br>
  <input type="number" step="0.01" name="precio" placeholder="Precio" required><br>
  <input type="file" name="imagen" accept="image/*" required><br>
  <button type="submit">Guardar</button>hola
</form>

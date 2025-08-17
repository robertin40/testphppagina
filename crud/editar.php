<?php
require '../db.php';

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM productos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$producto = $resultado->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nombre = $_POST['nombre'];
  $descripcion = $_POST['descripcion'];
  $precio = $_POST['precio'];

  // Si se sube una nueva imagen
  if (!empty($_FILES['imagen']['name'])) {
    $imagenNombre = uniqid() . '_' . $_FILES['imagen']['name'];
    move_uploaded_file($_FILES['imagen']['tmp_name'], '../uploads/' . $imagenNombre);
  } else {
    $imagenNombre = $producto['imagen']; // mantiene la anterior
  }

  $stmt = $conn->prepare("UPDATE productos SET nombre=?, descripcion=?, precio=?, imagen=? WHERE id=?");
  $stmt->bind_param("ssdsi", $nombre, $descripcion, $precio, $imagenNombre, $id);
  $stmt->execute();

  header("Location: ../admin_panel.php");
  exit;
}
?>

<h2>Editar Producto</h2>
<form method="POST" enctype="multipart/form-data">
  <input type="text" name="nombre" value="<?= $producto['nombre'] ?>" required><br>
  <textarea name="descripcion" required><?= $producto['descripcion'] ?></textarea><br>
  <input type="number" step="0.01" name="precio" value="<?= $producto['precio'] ?>" required><br>
  <input type="file" name="imagen" accept="image/*"><br>
  <p>Imagen actual: <img src="../uploads/<?= $producto['imagen'] ?>" width="100"></p>
  <button type="submit">Actualizar</button>
</form>

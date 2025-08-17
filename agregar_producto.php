<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nombre = $_POST['nombre'];
  $precio = $_POST['precio'];

  if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
    $imagenNombre = basename($_FILES['imagen']['name']);
    $imagenRuta = "uploads/" . $imagenNombre;

    if (!is_dir("uploads")) {
      mkdir("uploads", 0777, true);
    }

    if (move_uploaded_file($_FILES['imagen']['tmp_name'], $imagenRuta)) {
      $stmt = $conn->prepare("INSERT INTO productos (nombre, precio, imagen) VALUES (?, ?, ?)");
      $stmt->bind_param("sds", $nombre, $precio, $imagenNombre);

      if ($stmt->execute()) {
        echo "<p>Producto insertado correctamente.</p>";
      } else {
        echo "<p>Error al insertar producto: " . $stmt->error . "</p>";
      }
    } else {
      echo "<p>Error al subir la imagen.</p>";
    }
  } else {
    echo "<p>No se seleccionó una imagen o hubo un error en la carga.</p>";
  }
}
?>

<!-- FORMULARIO -->
<form method="POST" enctype="multipart/form-data">
  <input type="text" name="nombre" placeholder="Nombre del producto" required>
  <input type="number" name="precio" placeholder="Precio" required>
  <input type="file" name="imagen" accept="image/*" required>
  <button type="submit">Guardar producto</button>
</form>

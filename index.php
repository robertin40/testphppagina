<?php
session_start();
require 'db.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Tienda RetailPro</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      padding: 20px;
    }
    .container {
      max-width: 1000px;
      margin: 0 auto;
    }
    h1 {
      text-align: center;
    }
    .products {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      margin-top: 40px;
    }
    .product {
      background: white;
      padding: 15px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      text-align: center;
    }
    .product img {
      max-width: 100%;
      height: auto;
      margin-bottom: 10px;
    }
    .product h3 {
      margin-bottom: 10px;
    }
    .price {
      font-weight: bold;
      color: #2e86de;
    }
    .login-link {
      text-align: right;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="login-link">
      <?php if (isset($_SESSION['username'])): ?>
        <span>Hola, <?= htmlspecialchars($_SESSION['username']) ?> |</span>
        <a href="logout.php">Cerrar Sesión</a>
      <?php else: ?>
        <a href="login.php">Iniciar Sesión</a>
      <?php endif; ?>
    </div>
    <h1>Bienvenido a RetailPro</h1>
    <p style="text-align:center;">Explora nuestros productos destacados:</p>

    <div class="products">
      <?php
        $conexion = new mysqli("localhost", "root", "", "tienda");
        $resultado = $conexion->query("SELECT * FROM productos");

        while ($row = $resultado->fetch_assoc()) {
            echo "<div class='product'>";
            echo "<img src='uploads/" . htmlspecialchars($row['imagen']) . "' alt='Imagen de producto' width='200' height='200'>";
            echo "<h3>" . htmlspecialchars($row['nombre']) . "</h3>";
            echo "<p class='price'>S/ " . htmlspecialchars($row['precio']) . "</p>";
            echo "</div>";
        }
      ?>
    </div>
  </div>
</body>
</html>

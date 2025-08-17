<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    $sql = "UPDATE usuarios SET email = ?, phone = ? WHERE username = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("<div class='alert alert-danger'>Error PREPARE: " . $conn->error . "</div>");
    }

    $stmt->bind_param("sss", $email, $phone, $username);

    if (!$stmt->execute()) {
        die("<div class='alert alert-danger'>Error EXECUTE: " . $stmt->error . "</div>");
    }

    // PRG: redirige para evitar reenvío y recargar datos actualizados
   //header("Location: edit_profile.php?ok=1");
    header("Location: user_panel.php");
    exit;
}

// Obtener datos actuales
$sql = "SELECT email, phone FROM usuarios WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<h2>Editar Perfil</h2>

<?php if (isset($_GET['ok'])): ?>
<div class="alert alert-success">Datos actualizados correctamente</div>
<?php endif; ?>

<form method="post" action="edit_profile.php" id="edit-form">
    <p><strong>Usuario:</strong> <?= htmlspecialchars($username) ?></p>
    <div>
        <label>Email:</label><br>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
    </div>
    <div>
        <label>Teléfono:</label><br>
        <input type="text" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
    </div>
    <button type="submit">Guardar cambios</button>
</form>

<a href="profile.php">Volver al perfil</a>

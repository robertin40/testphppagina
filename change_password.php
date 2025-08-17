<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require 'db.php';
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

if (!isset($_SESSION['username']) || !isset($_SESSION['user_id'])) {
    if ($isAjax) {
        echo "<div class='alert alert-danger'>Sesión expirada. Vuelve a iniciar sesión.</div>";
    } else {
        header("Location: login.php");
    }
    exit;
}
$username = $_SESSION['username'];
$user_id  = $_SESSION['user_id'];
$mensaje  = "";

// Si se envía el formulario por AJAX
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $actual    = trim($_POST['actual'] ?? '');
    $nueva     = trim($_POST['nueva'] ?? '');
    $confirmar = trim($_POST['confirmar'] ?? '');

    if (empty($actual) || empty($nueva) || empty($confirmar)) {
        $mensaje = "<div class='alert alert-warning'>Todos los campos son obligatorios.</div>";
    } elseif ($nueva !== $confirmar) {
        $mensaje = "<div class='alert alert-warning'>La nueva contraseña y la confirmación no coinciden.</div>";
    } else {
        $sql = "SELECT password FROM usuarios WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows === 1) {
            $row = $resultado->fetch_assoc();
            if (password_verify($actual, $row['password'])) {
                $nueva_hash = password_hash($nueva, PASSWORD_BCRYPT);
                $update_sql = "UPDATE usuarios SET password = ? WHERE id = ?";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param("si", $nueva_hash, $user_id);

                if ($update_stmt->execute()) {
                    $mensaje = "<div class='alert alert-success'>Contraseña cambiada con éxito.</div>";
                } else {
                    $mensaje = "<div class='alert alert-danger'>Error al actualizar la contraseña.</div>";
                }
            } else {
                $mensaje = "<div class='alert alert-danger'>La contraseña actual es incorrecta.</div>";
            }
        } else {
            $mensaje = "<div class='alert alert-danger'>Usuario no encontrado.</div>";
        }
    }
}

// Formulario
?>
<h2>Cambiar Contraseña</h2>
<div id="mensaje"><?= $mensaje ?></div>
<form id="change-pass-form">
    <p><strong>Usuario:</strong> <?= htmlspecialchars($username) ?></p>
    <div>
        <label>Contraseña actual:</label><br>
        <input type="password" name="actual" required>
    </div>
    <div>
        <label>Nueva contraseña:</label><br>
        <input type="password" name="nueva" required>
    </div>
    <div>
        <label>Confirmar nueva contraseña:</label><br>
        <input type="password" name="confirmar" required>
    </div>
    <br>
    <button type="submit">Guardar cambios</button>
</form>

<script>
// Delegación de eventos para que funcione después de reemplazar contenido
document.addEventListener("submit", function(e) {
    if (e.target && e.target.id === "change-pass-form") {
        e.preventDefault();
        let formData = new FormData(e.target);

        fetch("change_password.php", {
            method: "POST",
            body: formData,
            headers: {
                "X-Requested-With": "XMLHttpRequest"
            }
        })
        .then(res => res.text())
        .then(html => {
            document.getElementById("section-content").innerHTML = html;
        })
        .catch(err => {
            document.getElementById("mensaje").innerHTML =
                "<div class='alert alert-danger'>Error en la solicitud.</div>";
        });
    }
});
</script>


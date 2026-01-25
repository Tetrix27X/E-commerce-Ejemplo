<?php
include "config/db.php";
include "includes/header.php";

$token = $_GET['token'] ?? '';
$res = $conn->query("SELECT * FROM usuarios WHERE token_recuperacion = '$token' AND token_expira > NOW()");
$usuario = $res->fetch_assoc();

if (!$usuario) {
    die("El enlace ha expirado o es inválido.");
}

if (isset($_POST['btnCambiar'])) {
    $nueva_pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Actualizamos la clave y borramos el token para que no se use de nuevo
    $conn->query("UPDATE usuarios SET password = '$nueva_pass', token_recuperacion = NULL, token_expira = NULL WHERE id = " . $usuario['id']);
    
    header("Location: auth/login.php?res=cambio_ok");
    exit;
}
?>

<main class="container" style="max-width: 400px; margin-top: 80px;">
    <div class="profile-card" style="padding: 30px;">
        <h3>Nueva Contraseña</h3>
        <form method="POST">
            <input type="password" name="password" placeholder="Escribe tu nueva clave" required class="input-profile" style="margin-bottom: 15px;">
            <button type="submit" name="btnCambiar" class="btn-primary" style="width: 100%;">Actualizar Contraseña</button>
        </form>
    </div>
</main>
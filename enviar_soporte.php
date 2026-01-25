<?php
session_start();
include "config/db.php"; // Incluimos la conexión a la base de datos

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $asunto_seleccionado = $_POST['asunto'];
    $asunto_final = ($asunto_seleccionado === 'Otro') ? $_POST['asunto_extra'] : $asunto_seleccionado;
    $mensaje_usuario = htmlspecialchars($_POST['mensaje']);
    
    // Datos del usuario (si está logueado)
    $user_id = isset($_SESSION['user']['id']) ? $_SESSION['user']['id'] : null;
    $usuario_nombre = isset($_SESSION['user']) ? $_SESSION['user']['nombre'] : "Usuario Invitado";
    $usuario_email = isset($_SESSION['user']) ? $_SESSION['user']['email'] : "No proporcionado";

    // --- 1. GUARDAR EN LA BASE DE DATOS ---
    $stmt = $conn->prepare("INSERT INTO tickets_soporte (usuario_id, asunto, mensaje) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $asunto_final, $mensaje_usuario);
    $stmt->execute();
    $stmt->close();

    // --- 2. ENVIAR POR CORREO ELECTRÓNICO ---
    $destinatario = "soporte@tuempresa.com"; 
    $titulo_correo = "NUEVO TICKET [#". $conn->insert_id ."]: " . $asunto_final;

    $cuerpo = "
    <html>
    <head><title>Nuevo Ticket de Soporte</title></head>
    <body style='font-family: Arial, sans-serif;'>
        <h2 style='color: #1e293b;'>Detalles del Soporte</h2>
        <p><strong>Usuario:</strong> $usuario_nombre</p>
        <p><strong>Email:</strong> $usuario_email</p>
        <p><strong>Asunto:</strong> $asunto_final</p>
        <hr>
        <p><strong>Mensaje del cliente:</strong></p>
        <p style='background: #f1f5f9; padding: 15px; border-radius: 8px;'>$mensaje_usuario</p>
        <br>
        <p><small>Este ticket ha sido guardado en la base de datos de la tienda.</small></p>
    </body>
    </html>
    ";

    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: TiendaPro Soporte <noreply@tiendapro.com>" . "\r\n";

    if (mail($destinatario, $titulo_correo, $cuerpo, $headers)) {
        header("Location: soporte.php?enviado=1");
    } else {
        // Aunque el mail falle, el ticket ya quedó guardado en la BD
        header("Location: soporte.php?enviado=1&mail_error=1");
    }
} else {
    header("Location: soporte.php");
}
exit;
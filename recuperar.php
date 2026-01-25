<?php
include "config/db.php";
include "includes/header.php";

// IMPORTANTE: Cargar la librería PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if (isset($_POST['btnRecuperar'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $res = $conn->query("SELECT id FROM usuarios WHERE email = '$email'");

    if ($res->num_rows > 0) {
        // 1. Generar Token y Expiración
        $token = bin2hex(random_bytes(20));
        $expira = date("Y-m-d H:i:s", strtotime('+1 hour'));

        $conn->query("UPDATE usuarios SET token_recuperacion = '$token', token_expira = '$expira' WHERE email = '$email'");

        // 2. Configurar el Link (Ajustar cuando subas a la web real)
        $link = "http://localhost/E-COMMERCE-EJEMPLO/reset_password.php?token=$token";

        // 3. Enviar Correo con PHPMailer
        $mail = new PHPMailer(true);

        try {
            // Ajustes del servidor SMTP
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'aymthewebdealer@gmail.com'; // CAMBIA ESTO
            $mail->Password   = 'zxop cvyw osxr oqup'; // TU CLAVE DE APP GOOGLE
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // Destinatarios
            $mail->setFrom('aymthewebdealer@gmail.com', 'TiendaPro Soporte');
            $mail->addAddress($email);

            // Contenido del mail
            $mail->isHTML(true);
            $mail->Subject = 'Restablecer Contrasena - TiendaPro';
            $mail->Body    = "
                <div style='font-family: sans-serif; border: 1px solid #eee; padding: 20px; border-radius: 10px;'>
                    <h3 style='color: #2563eb;'>Solicitud de cambio de contraseña</h3>
                    <p>Hola, recibimos una solicitud para restablecer tu contraseña en <strong>TiendaPro</strong>.</p>
                    <p>Haz clic en el siguiente botón para elegir una nueva clave:</p>
                    <a href='$link' style='display: inline-block; background: #2563eb; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Cambiar Contraseña</a>
                    <hr style='border: 0; border-top: 1px solid #eee; margin: 20px 0;'>
                    <p style='font-size: 12px; color: #64748b;'>Si no solicitaste este cambio, puedes ignorar este correo de forma segura.</p>
                </div>
            ";

            $mail->send();
            $msg = "El correo de recuperación ha sido enviado. Revisa tu bandeja de entrada.";
        } catch (Exception $e) {
            $error = "No se pudo enviar el correo. Error: {$mail->ErrorInfo}";
        }
    } else {
        $error = "Ese correo no existe en nuestra base de datos.";
    }
}
?>

<main class="container" style="max-width: 400px; margin-top: 80px;">
    <div class="profile-card" style="background: white; padding: 30px; text-align: center; border-radius: 15px; box-shadow: var(--shadow);">
        <i class="fas fa-key" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 20px;"></i>
        <h3>Recuperar Contraseña</h3>
        <p style="color: #64748b; font-size: 14px; margin-bottom: 20px;">Te enviaremos un enlace seguro para restablecer tu acceso.</p>
        
        <?php if(isset($msg)): ?>
            <p style="background: #d1fae5; color: #065f46; padding: 10px; border-radius: 8px; font-size: 14px;"><?= $msg ?></p>
        <?php endif; ?>

        <?php if(isset($error)): ?>
            <p style="background: #fee2e2; color: #dc2626; padding: 10px; border-radius: 8px; font-size: 14px;"><?= $error ?></p>
        <?php endif; ?>

        <form method="POST" style="margin-top: 20px;">
            <label style="display: block; text-align: left; font-size: 14px; margin-bottom: 5px;">Tu correo electrónico</label>
            <input type="email" name="email" placeholder="correo@ejemplo.com" required class="input-profile" style="margin-bottom: 20px; width: 100%; box-sizing: border-box; padding: 10px;">
            
            <button type="submit" name="btnRecuperar" class="btn-primary" style="width: 100%; padding: 12px; font-weight: bold;">
                Enviar enlace de recuperación
            </button>
        </form>

        <div style="margin-top: 20px;">
            <a href="auth/login.php" style="color: var(--text-muted); text-decoration: none; font-size: 13px;">
                <i class="fas fa-arrow-left"></i> Volver al inicio de sesión
            </a>
        </div>
    </div>
</main>

<?php include "includes/footer.php"; ?>
<?php include "../includes/header.php"; ?>

<main class="container" style="max-width: 450px; margin-top: 60px;">
    <form action="login_process.php" method="POST">
        <h2 style="margin-bottom: 20px; text-align: center;">Iniciar Sesión</h2>
        
        <?php if (isset($_GET['error'])): ?>
            <div style="background: #fee2e2; color: #dc2626; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; border: 1px solid #fecaca; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-exclamation-circle"></i> 
                <span>Correo o contraseña incorrectos.</span>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['res']) && $_GET['res'] == 'cambio_ok'): ?>
            <div style="background: #d1fae5; color: #065f46; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; border: 1px solid #a7f3d0; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-check-circle"></i> 
                <span>¡Contraseña actualizada con éxito!</span>
            </div>
        <?php endif; ?>

        <label for="email">Correo electrónico</label>
        <input type="email" name="email" id="email" placeholder="correo@ejemplo.com" required>

        <label for="password">Contraseña</label>
        <input type="password" name="password" id="password" placeholder="Tu contraseña" required style="margin-bottom: 5px;">
        
        <div style="text-align: right; margin-bottom: 20px;">
            <a href="../recuperar.php" style="font-size: 12px; color: var(--primary); text-decoration: none; font-weight: 500;">
                ¿Olvidaste tu contraseña?
            </a>
        </div>

        <button type="submit" class="btn">Entrar</button>

        <p style="margin-top: 25px; text-align: center; font-size: 14px; color: var(--text-muted);">
            ¿No tienes una cuenta? <a href="register.php" style="color: var(--primary); font-weight: 600; text-decoration: none;">Regístrate aquí</a>
        </p>
    </form>
</main>

</body>
</html>
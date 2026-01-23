<?php include "../includes/header.php"; ?>

<main class="container" style="max-width: 450px; margin-top: 60px;">
    <form action="login_process.php" method="POST">
        <h2 style="margin-bottom: 20px; text-align: center;">Iniciar Sesión</h2>
        
        <?php if (isset($_GET['error'])): ?>
            <div style="background: #fee2e2; color: #dc2626; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; border: 1px solid #fecaca; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-exclamation-circle"></i> 
                <span>Correo o contraseña incorrectos. Inténtalo de nuevo.</span>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'debes_loguearte'): ?>
            <div style="background: #fff3cd; color: #856404; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; border: 1px solid #ffeeba; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-info-circle"></i> 
                <span>Debes iniciar sesión para agregar productos.</span>
            </div>
        <?php endif; ?>

        <label for="email">Correo electrónico</label>
        <input type="email" name="email" id="email" placeholder="correo@ejemplo.com" required>

        <label for="password">Contraseña</label>
        <input type="password" name="password" id="password" placeholder="Tu contraseña" required>

        <button type="submit" class="btn">Entrar</button>

        <p style="margin-top: 25px; text-align: center; font-size: 14px; color: var(--text-muted);">
            ¿No tienes una cuenta? <a href="register.php" style="color: var(--primary); font-weight: 600; text-decoration: none;">Regístrate aquí</a>
        </p>
    </form>
</main>

</body>
</html>
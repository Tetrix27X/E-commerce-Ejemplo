<?php include "../includes/header.php"; ?>

<main class="container" style="max-width: 500px; margin-top: 50px; padding-bottom: 50px;">
    <form action="register_process.php" method="POST">
        <h2 style="margin-bottom: 25px; text-align: center; font-weight: 800;">Crea tu cuenta</h2>

        <?php if (isset($_GET['error'])): ?>
            <?php if ($_GET['error'] == 'email_existe'): ?>
                <div style="background: #fee2e2; color: #dc2626; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; border: 1px solid #fecaca; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-exclamation-triangle"></i> 
                    <span>Este correo ya está registrado. Intenta con otro o inicia sesión.</span>
                </div>
            <?php elseif ($_GET['error'] == 'db'): ?>
                <div style="background: #fef2f2; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; border: 1px solid #fecaca;">
                    Hubo un problema técnico en la base de datos.
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div>
                <label style="font-size: 0.85rem; font-weight: 600;">Nombre</label>
                <input type="text" name="nombre" placeholder="Ej: Juan" required>
            </div>
            <div>
                <label style="font-size: 0.85rem; font-weight: 600;">Apellido</label>
                <input type="text" name="apellido" placeholder="Ej: Pérez" required>
            </div>
        </div>

        <label style="font-size: 0.85rem; font-weight: 600;">Correo Electrónico</label>
        <input type="email" name="email" placeholder="tu@gmail.com" required>

        <label style="font-size: 0.85rem; font-weight: 600;">Número de teléfono</label>
        <input type="text" name="telefono" placeholder="Ej: +598 99 123 456" required>

        <label style="font-size: 0.85rem; font-weight: 600;">Dirección de envío</label>
        <input type="text" name="direccion" placeholder="Calle, Número, Ciudad" required>

        <label style="font-size: 0.85rem; font-weight: 600;">Contraseña</label>
        <input type="password" name="password" placeholder="Mínimo 6 caracteres" required style="margin-bottom: 25px;">

        <button type="submit" class="btn" style="width: 100%; padding: 14px; font-size: 1rem;">Registrarse ahora</button>
        
        <p style="margin-top: 20px; font-size: 14px; text-align: center; color: var(--text-muted);">
            ¿Ya tienes cuenta? <a href="login.php" style="color: var(--primary); font-weight: 600; text-decoration: none;">Inicia sesión aquí</a>
        </p>
    </form>
</main>

</body>
</html>
<?php
session_start();
include "../config/db.php";

// SEGURIDAD: Si no es admin, fuera de aquí
if (!isset($_SESSION['user']) || $_SESSION['user']['rol'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

include "../includes/header.php";
?>

<main class="container" style="margin-top: 50px; max-width: 900px;">
    <div class="profile-header">
        <h1 class="title-bold">Panel de Control</h1>
        <span class="profile-label" style="background: #dcfce7; color: #166534; padding: 5px 12px; border-radius: 20px;">Sesión de Administrador</span>
    </div>

    <div class="profile-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 30px;">

        <a href="productos.php" style="text-decoration: none;">
            <div class="profile-card" style="text-align: center; transition: 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <i class="fas fa-box" style="font-size: 40px; color: #2563eb; margin-bottom: 15px;"></i>
                <h3 style="color: #1e293b;">Productos</h3>
                <p style="color: #64748b; font-size: 14px;">Subir, editar y eliminar el stock de la tienda.</p>
            </div>
        </a>

        <a href="pedidos.php" style="text-decoration: none;">
            <div class="profile-card" style="text-align: center; transition: 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <i class="fas fa-clipboard-list" style="font-size: 40px; color: #2563eb; margin-bottom: 15px;"></i>
                <h3 style="color: #1e293b;">Pedidos</h3>
                <p style="color: #64748b; font-size: 14px;">Ver ventas, cambiar estados y generar comprobantes.</p>
            </div>
        </a>

        <a href="categorias.php" style="text-decoration: none;">
            <div class="profile-card" style="text-align: center; transition: 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <i class="fas fa-tags" style="font-size: 40px; color: #2563eb; margin-bottom: 15px;"></i>
                <h3 style="color: #1e293b;">Categorías</h3>
                <p style="color: #64748b; font-size: 14px;">Organizar productos por secciones (Ropa, Electrónica, etc).</p>
            </div>
        </a>

        <a href="tickets.php" style="text-decoration: none;">
            <div class="profile-card" style="text-align: center; transition: 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <i class="fas fa-headset" style="font-size: 40px; color: #f59e0b; margin-bottom: 15px;"></i>
                <h3 style="color: #1e293b;">Soporte</h3>
                <p style="color: #64748b; font-size: 14px;">Gestionar tickets de ayuda y consultas de usuarios.</p>
            </div>
        </a>

    </div>
</main>

<footer style="margin-top: 50px; padding: 40px 0; background: white; border-top: 1px solid #e2e8f0; text-align: center;">
    <p style="color: var(--text-muted); font-size: 14px;">
        &copy; <?= date('Y') ?> TheWebDealer - Todos los derechos reservados.
    </p>
</footer>

<script src="../assets/js/app.js"></script>
</body>
</html>
<?php
include "config/db.php";
include "includes/header.php";

if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

$query = "SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY fecha DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$resultado = $stmt->get_result();
?>

<main class="container" style="margin-top: 40px; min-height: 70vh;">
    <h1 style="margin-bottom: 30px;"><i class="fas fa-box"></i> Mis Compras</h1>

    <?php if ($resultado->num_rows > 0): ?>
        <div class="orders-list">
            <?php while ($pedido = $resultado->fetch_assoc()): ?>
                <?php 
                    // 1. Obtenemos el estado real de la base de datos
                    $estado_real = $pedido['estado'] ?? 'Procesando'; 
                    
                    // 2. Definimos colores dinámicos (Fondo y Texto) para que se vea igual que en el Admin
                    $bg_color = '#fef9c3'; $text_color = '#854d0e'; // Procesando (Amarillo)
                    if($estado_real == 'Enviado') { $bg_color = '#e0f2fe'; $text_color = '#0369a1'; } // Azul
                    if($estado_real == 'Entregado') { $bg_color = '#dcfce7'; $text_color = '#166534'; } // Verde
                    if($estado_real == 'Cancelado') { $bg_color = '#fee2e2'; $text_color = '#991b1b'; } // Rojo
                ?>

                <div class="product-card" style="display: flex; justify-content: space-between; align-items: center; padding: 25px; margin-bottom: 20px; flex-direction: row; background: white; border-radius: 12px; box-shadow: var(--shadow);">
                    <div>
                        <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 8px;">
                            <i class="far fa-calendar-alt"></i> Compra realizada el <?= date("d/m/Y", strtotime($pedido['fecha'])) ?>
                        </p>
                        
                        <h3 style="margin: 5px 0; font-size: 1.2rem;">Total: <span style="color: var(--primary);">U$S <?= number_format($pedido['total'], 2) ?></span></h3>
                        
                        <div style="margin-top: 10px;">
                            <span style="background: <?= $bg_color ?>; color: <?= $text_color ?>; padding: 6px 14px; border-radius: 20px; font-size: 11px; font-weight: 800; text-transform: uppercase; display: inline-block;">
                                <?= htmlspecialchars($estado_real) ?>
                            </span>
                        </div>
                    </div>
                    <a href="ver_pedido.php?id=<?= $pedido['id'] ?>" class="btn" style="width: auto; padding: 12px 25px; font-size: 0.9rem;">
                        Ver detalle <i class="fas fa-chevron-right" style="margin-left: 5px; font-size: 10px;"></i>
                    </a>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: 80px 20px; background: white; border-radius: 15px; box-shadow: var(--shadow);">
            <i class="fas fa-shopping-bag" style="font-size: 4rem; color: #f1f5f9; margin-bottom: 20px;"></i>
            <h2 style="color: #475569;">Aún no has realizado compras</h2>
            <p style="color: #94a3b8; margin-bottom: 30px;">¡Tus mejores productos te están esperando!</p>
            <a href="index.php" class="btn" style="width: auto; padding: 12px 40px;">Ir a la tienda</a>
        </div>
    <?php endif; ?>
</main>

<footer style="margin-top: 50px; padding: 40px 0; background: white; border-top: 1px solid #e2e8f0; text-align: center;">
    <p style="color: var(--text-muted); font-size: 14px;">
        &copy; <?= date('Y') ?> TheWebDealer - Todos los derechos reservados.
    </p>
</footer>

<script src="assets/js/app.js"></script>
</body>
</html>
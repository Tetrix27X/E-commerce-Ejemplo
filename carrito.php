<?php
include "config/db.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// --- LÓGICA DE LIMPIEZA DE PRODUCTOS BORRADOS ---
if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) {
    $ids = array_keys($_SESSION['carrito']);
    $ids_string = implode(',', $ids);
    $query = $conn->query("SELECT id FROM productos WHERE id IN ($ids_string)");
    $existentes = [];
    while ($row = $query->fetch_assoc()) {
        $existentes[] = $row['id'];
    }
    foreach ($_SESSION['carrito'] as $id_en_carrito => $cantidad) {
        if (!in_array($id_en_carrito, $existentes)) {
            unset($_SESSION['carrito'][$id_en_carrito]);
        }
    }
}

$carrito = $_SESSION['carrito'] ?? [];
$total_carrito = 0;
$hay_envio_gratis = false;

include "includes/header.php";
?>

<main class="container" style="margin-top: 40px; min-height: 60vh;">
    <h2 style="margin-bottom: 20px;"><i class="fas fa-shopping-cart"></i> Tu Carrito de Compras</h2>

    <?php if (empty($carrito)): ?>
        <div style="text-align: center; padding: 60px; background: white; border-radius: 12px; box-shadow: var(--shadow);">
            <i class="fas fa-cart-arrow-down" style="font-size: 4rem; color: #eee; margin-bottom: 20px;"></i>
            <p style="font-size: 1.2rem; color: var(--text-muted);">El carrito está vacío.</p>
            <br>
            <a href="index.php" class="btn" style="width: auto; padding: 10px 30px;">Ir a comprar</a>
        </div>
    <?php else: ?>
        <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: var(--shadow);">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; border-bottom: 2px solid #f8fafc;">
                        <th style="padding: 15px;">Producto</th>
                        <th style="padding: 15px;">Cantidad</th>
                        <th style="padding: 15px;">Precio Unit.</th>
                        <th style="padding: 15px;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($carrito as $id => $cantidad): 
                        $stmt = $conn->prepare("SELECT * FROM productos WHERE id = ?");
                        $stmt->bind_param("i", $id);
                        $stmt->execute();
                        $p = $stmt->get_result()->fetch_assoc();
                        
                        if (!$p) continue; 

                        // LÓGICA DE DESCUENTO Y ENVÍO
                        $desc = $p['descuento'] ?? 0;
                        $precio_unitario = $p['precio'] - ($p['precio'] * ($desc / 100));
                        $subtotal = $precio_unitario * $cantidad;
                        $total_carrito += $subtotal;
                        
                        if ($p['envio_gratis'] == 1) $hay_envio_gratis = true;
                    ?>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 15px;">
                            <span style="font-weight: 600;"><?= htmlspecialchars($p['nombre']) ?></span>
                            <?php if ($desc > 0): ?>
                                <br><small style="color: #ef4444; font-weight: 700;">Desc. <?= $desc ?>% aplicado</small>
                            <?php endif; ?>
                            <?php if ($p['envio_gratis']): ?>
                                <br><small style="color: #10b981; font-weight: 700;"><i class="fas fa-truck"></i> Envío Gratis</small>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 15px;"><?= $cantidad ?></td>
                        <td style="padding: 15px;">
                            <?php if ($desc > 0): ?>
                                <span style="text-decoration: line-through; color: #64748b; font-size: 0.8rem;">U$S <?= number_format($p['precio'], 2) ?></span><br>
                            <?php endif; ?>
                            U$S <?= number_format($precio_unitario, 2) ?>
                        </td>
                        <td style="padding: 15px; font-weight: 700; color: var(--primary);">U$S <?= number_format($subtotal, 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div style="text-align: right; margin-top: 30px; padding-top: 20px; border-top: 2px solid #f8fafc;">
                <?php if ($hay_envio_gratis): ?>
                    <p style="color: #10b981; font-weight: 700; margin-bottom: 10px;">
                        <i class="fas fa-check-circle"></i> ¡Tu pedido incluye Envío Gratis!
                    </p>
                <?php endif; ?>

                <h2 style="margin-bottom: 20px;">Total: <span style="color: var(--primary);">U$S <?= number_format($total_carrito, 2) ?></span></h2>
                
                <div style="display: flex; justify-content: flex-end; align-items: center; gap: 20px;">
                    <a href="acciones.php?limpiar=true" style="color: #ef4444; text-decoration: none; font-weight: 600; font-size: 14px;">
                        <i class="fas fa-trash-alt"></i> Vaciar carrito
                    </a>
                    
                    <?php if ($total_carrito > 0): ?>
                        <a href="checkout.php" class="btn" style="width: auto; padding: 12px 40px;">
                            Finalizar Compra <i class="fas fa-arrow-right" style="margin-left: 10px;"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>

<footer style="margin-top: 50px; padding: 40px 0; background: white; border-top: 1px solid #e2e8f0; text-align: center;">
    <p style="color: var(--text-muted); font-size: 14px;">
        &copy; <?= date('Y') ?> TheWebDealer - Todos los derechos reservados.
    </p>
</footer>

<script src="assets/js/app.js"></script>
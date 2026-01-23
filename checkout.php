<?php
include "config/db.php";
include "includes/header.php";

// 1. Protección de seguridad
if (!isset($_SESSION['user']) || empty($_SESSION['carrito'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user']['id'];
$total = 0;

// 2. Calcular total para mostrar en el resumen
foreach ($_SESSION['carrito'] as $id => $cant) {
    $res = $conn->query("SELECT precio FROM productos WHERE id = $id");
    if ($p = $res->fetch_assoc()) {
        $total += ($p['precio'] * $cant);
    }
}

// 3. PROCESAR COMPRA AL HACER CLICK EN EL BOTÓN
if (isset($_POST['confirmar_pago'])) {
    $conn->begin_transaction(); // Inicia transacción para evitar datos corruptos

    try {
        // A. Crear el Pedido Principal
        $ins_p = $conn->prepare("INSERT INTO pedidos (usuario_id, total, estado, fecha) VALUES (?, ?, 'Entregado', NOW())");
        $ins_p->bind_param("id", $user_id, $total);
        $ins_p->execute();
        $pedido_id = $conn->insert_id;

        // B. Recorrer carrito para detalles y stock
        foreach ($_SESSION['carrito'] as $id => $cant) {
            $res = $conn->query("SELECT precio, stock FROM productos WHERE id = $id");
            $prod = $res->fetch_assoc();
            $precio_unitario = $prod['precio'];

            // Guardar en pedido_detalle
            $ins_d = $conn->prepare("INSERT INTO pedido_detalle (pedido_id, producto_id, cantidad, precio) VALUES (?, ?, ?, ?)");
            $ins_d->bind_param("iiid", $pedido_id, $id, $cant, $precio_unitario);
            $ins_d->execute();

            // Descontar Stock real
            $nuevo_stock = $prod['stock'] - $cant;
            if ($nuevo_stock < 0) throw new Exception("Stock insuficiente para uno de los productos.");
            
            $conn->query("UPDATE productos SET stock = $nuevo_stock WHERE id = $id");
        }

        // C. Limpiar Carrito de la Base de Datos y de la Sesión
        $conn->query("DELETE FROM carrito WHERE usuario_id = $user_id");
        unset($_SESSION['carrito']);

        $conn->commit(); // Guardar todos los cambios permanentemente
        
        // Redirigir a una página de éxito (puedes usar mis_pedidos o una personalizada)
        header("Location: mis_pedidos.php?pago=exitoso");
        exit;

    } catch (Exception $e) {
        $conn->rollback(); // Si algo falla, deshace todo lo anterior (no se crea el pedido)
        $error_compra = $e->getMessage();
    }
}
?>

<main class="container" style="margin-top: 60px; max-width: 600px; min-height: 60vh;">
    <div style="background: white; padding: 40px; border-radius: 15px; box-shadow: var(--shadow); text-align: center;">
        <i class="fas fa-check-circle" style="font-size: 4rem; color: #10b981; margin-bottom: 20px;"></i>
        <h2 style="margin-bottom: 10px;">Resumen de tu compra</h2>
        <p style="color: var(--text-muted); margin-bottom: 30px;">Revisa el monto antes de confirmar el pago.</p>
        
        <?php if (isset($error_compra)): ?>
            <p style="color: red; background: #fee2e2; padding: 10px; border-radius: 5px;"><?= $error_compra ?></p>
        <?php endif; ?>

        <div style="background: #f8fafc; padding: 25px; border-radius: 12px; margin-bottom: 30px; border: 1px solid #e2e8f0;">
            <p style="font-size: 1rem; color: var(--text-muted); margin-bottom: 5px;">Total a pagar:</p>
            <h1 style="color: var(--text-main); font-size: 2.5rem;">U$S <?= number_format($total, 2) ?></h1>
        </div>

        <form method="POST">
            <button type="submit" name="confirmar_pago" class="btn" style="width: 100%; padding: 18px; font-size: 1.1rem; font-weight: 700;">
                <i class="fas fa-lock"></i> CONFIRMAR Y PAGAR
            </button>
        </form>
        
        <div style="margin-top: 25px;">
            <a href="carrito.php" style="color: var(--text-muted); text-decoration: none; font-size: 14px; font-weight: 500;">
                <i class="fas fa-arrow-left"></i> Volver al carrito
            </a>
        </div>
    </div>
</main>

<footer style="margin-top: 50px; padding: 40px 0; background: white; border-top: 1px solid #e2e8f0; text-align: center;">
    <p style="color: var(--text-muted); font-size: 14px;">
        &copy; <?= date('Y') ?> TheWebDealer - Todos los derechos reservados.
    </p>
</footer>

<script src="assets/js/app.js"></script>

</body>
</html>
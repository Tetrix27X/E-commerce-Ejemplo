<?php
include "config/db.php";
include "includes/header.php";

// 1. Protección de seguridad inicial
if (!isset($_SESSION['user']) || empty($_SESSION['carrito'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user']['id'];
$total = 0;
$productos_procesados = [];

// --- NUEVO: Obtener IDs seleccionados desde el checklist (si se envió el formulario) ---
$seleccionados = isset($_POST['ids_seleccionados']) ? explode(',', $_POST['ids_seleccionados']) : array_keys($_SESSION['carrito']);

// 2. Calcular total REAL solo de los seleccionados
foreach ($_SESSION['carrito'] as $id => $cant) {
    if (in_array($id, $seleccionados)) {
        $res = $conn->query("SELECT * FROM productos WHERE id = $id");
        if ($p = $res->fetch_assoc()) {
            $descuento = $p['descuento'] ?? 0;
            $precio_final = $p['precio'] - ($p['precio'] * ($descuento / 100));
            
            $total += ($precio_final * $cant);

            $productos_procesados[] = [
                'id' => $id,
                'cantidad' => $cant,
                'precio_unitario' => $precio_final,
                'stock_actual' => $p['stock'],
                'nombre' => $p['nombre'],
                'imagen' => $p['imagen']
            ];
        }
    }
}

// 3. PROCESAR COMPRA
if (isset($_POST['confirmar_pago']) && $total > 0) {
    $conn->begin_transaction();

    try {
        $u_res = $conn->query("SELECT direccion, telefono FROM usuarios WHERE id = $user_id");
        $u_data = $u_res->fetch_assoc();
        $dir = $u_data['direccion'] ?? 'Dirección no especificada';
        $tel = $u_data['telefono'] ?? 'Sin teléfono';

        $ins_p = $conn->prepare("INSERT INTO pedidos (usuario_id, total, direccion, telefono, estado, fecha) VALUES (?, ?, ?, ?, 'Procesando', NOW())");
        $ins_p->bind_param("idss", $user_id, $total, $dir, $tel);
        $ins_p->execute();
        $pedido_id = $conn->insert_id;

        foreach ($productos_procesados as $item) {
            if ($item['stock_actual'] < $item['cantidad']) {
                throw new Exception("Stock insuficiente para: " . $item['nombre']);
            }

            $ins_d = $conn->prepare("INSERT INTO pedido_detalle (pedido_id, producto_id, cantidad, precio) VALUES (?, ?, ?, ?)");
            $ins_d->bind_param("iiid", $pedido_id, $item['id'], $item['cantidad'], $item['precio_unitario']);
            $ins_d->execute();

            $nuevo_stock = $item['stock_actual'] - $item['cantidad'];
            $upd_s = $conn->prepare("UPDATE productos SET stock = ? WHERE id = ?");
            $upd_s->bind_param("ii", $nuevo_stock, $item['id']);
            $upd_s->execute();

            // --- NUEVO: Eliminar de la sesión y BD del carrito SOLO lo pagado ---
            unset($_SESSION['carrito'][$item['id']]);
            $conn->query("DELETE FROM carrito WHERE usuario_id = $user_id AND producto_id = " . $item['id']);
        }

        $conn->commit();
        echo "<script>window.location.href='mis_pedidos.php?pago=exitoso';</script>";
        exit;

    } catch (Exception $e) {
        $conn->rollback();
        $error_compra = $e->getMessage();
    }
}
?>

<main class="container" style="margin-top: 40px; max-width: 650px; min-height: 70vh;">
    <div style="background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center;">
        <i class="fas fa-shopping-bag" style="font-size: 3rem; color: var(--primary); margin-bottom: 20px;"></i>
        <h2 style="margin-bottom: 10px; font-weight: 800;">Finalizar Compra</h2>
        <p style="color: #64748b; margin-bottom: 30px;">Selecciona qué productos pagar ahora.</p>

        <?php if (isset($error_compra)): ?>
            <p style="color: #ef4444; background: #fee2e2; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 600;">
                <i class="fas fa-exclamation-triangle"></i> <?= $error_compra ?>
            </p>
        <?php endif; ?>

        <div id="checkout-list" style="text-align: left; margin-bottom: 30px; border: 1px solid #f1f5f9; border-radius: 12px; overflow: hidden;">
            <?php 
            // Para la checklist mostramos TODOS los del carrito original
            $res_all = $conn->query("SELECT * FROM productos WHERE id IN (" . implode(',', array_keys($_SESSION['carrito'])) . ")");
            while($row = $res_all->fetch_assoc()): 
                $cant = $_SESSION['carrito'][$row['id']];
                $desc = $row['descuento'] ?? 0;
                $p_u = $desc > 0 ? $row['precio'] * (1 - $desc / 100) : $row['precio'];
                $sub = $p_u * $cant;
            ?>
                <div class="item-check" style="display: flex; align-items: center; gap: 15px; padding: 15px; border-bottom: 1px solid #f1f5f9; transition: 0.3s;">
                    <input type="checkbox" checked class="product-cb" 
                           data-id="<?= $row['id'] ?>" 
                           data-subtotal="<?= $sub ?>"
                           style="width: 18px; height: 18px; cursor: pointer;">
                    <img src="<?= $row['imagen'] ?>" style="width: 45px; height: 45px; object-fit: contain; border-radius: 5px;">
                    <div style="flex: 1;">
                        <h4 style="margin: 0; font-size: 0.9rem; color: #1e293b;"><?= htmlspecialchars($row['nombre']) ?></h4>
                        <span style="font-size: 0.8rem; color: #64748b;"><?= $cant ?> un. x U$S <?= number_format($p_u, 2) ?></span>
                    </div>
                    <span style="font-weight: 700; color: #1e293b;">U$S <?= number_format($sub, 2) ?></span>
                </div>
            <?php endwhile; ?>
        </div>

        <div style="background: #1e293b; padding: 25px; border-radius: 15px; margin-bottom: 30px;">
            <p style="font-size: 0.85rem; color: #94a3b8; margin-bottom: 5px; text-transform: uppercase;">Total seleccionado:</p>
            <h1 style="color: white; font-size: 2.8rem; margin: 0;">U$S <span id="total-val">0.00</span></h1>
        </div>

        <form method="POST" id="form-pago">
            <input type="hidden" name="ids_seleccionados" id="ids_hidden">
            <button type="submit" name="confirmar_pago" id="btn-submit" style="width: 100%; padding: 20px; font-size: 1.1rem; font-weight: 700; background: #10b981; color: white; border: none; border-radius: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; transition: 0.3s;">
                <i class="fas fa-check-circle"></i> CONFIRMAR Y PAGAR
            </button>
        </form>
        
        <div style="margin-top: 25px;">
            <a href="carrito.php" style="color: #64748b; text-decoration: none; font-size: 0.9rem; font-weight: 500;">
                <i class="fas fa-arrow-left"></i> Modificar carrito
            </a>
        </div>
    </div>
</main>

<script>
const checks = document.querySelectorAll('.product-cb');
const display = document.getElementById('total-val');
const hiddenInput = document.getElementById('ids_hidden');
const btn = document.getElementById('btn-submit');

function rellenarTotal() {
    let total = 0;
    let ids = [];
    checks.forEach(c => {
        if(c.checked) {
            total += parseFloat(c.dataset.subtotal);
            ids.push(c.dataset.id);
            c.closest('.item-check').style.opacity = "1";
        } else {
            c.closest('.item-check').style.opacity = "0.4";
        }
    });
    display.innerText = total.toLocaleString('en-US', { minimumFractionDigits: 2 });
    hiddenInput.value = ids.join(',');
    btn.disabled = ids.length === 0;
    btn.style.opacity = ids.length === 0 ? "0.5" : "1";
}

checks.forEach(c => c.addEventListener('change', rellenarTotal));
window.onload = rellenarTotal;
</script>

<footer style="margin-top: 50px; padding: 40px 0; background: white; border-top: 1px solid #e2e8f0; text-align: center;">
    <p style="color: var(--text-muted); font-size: 14px;">
        &copy; <?= date('Y') ?> TheWebDealer - Todos los derechos reservados.
    </p>
</footer>
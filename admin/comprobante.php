<?php
session_start();
include "../config/db.php";

if (!isset($_GET['id']) || $_SESSION['user']['rol'] !== 'admin') { exit; }

$id = intval($_GET['id']);
// Traer pedido y cliente
$res = $conn->query("SELECT p.*, u.nombre, u.email FROM pedidos p JOIN usuarios u ON p.usuario_id = u.id WHERE p.id = $id");
$pedido = $res->fetch_assoc();

// Traer detalles
$detalles = $conn->query("SELECT pd.*, pr.nombre FROM pedido_detalle pd JOIN productos pr ON pd.producto_id = pr.id WHERE pd.pedido_id = $id");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante #<?= $id ?></title>
    <style>
        body { font-family: sans-serif; padding: 40px; color: #333; }
        .header { border-bottom: 2px solid #eee; padding-bottom: 20px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        .total { text-align: right; margin-top: 30px; font-size: 1.5rem; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.close()">Cerrar</button>
    </div>
    <div class="header">
        <h1>TiendaPro</h1>
        <p><strong>Comprobante de Venta #<?= $id ?></strong></p>
        <p>Cliente: <?= $pedido['nombre'] ?> (<?= $pedido['email'] ?>)</p>
        <p>Fecha: <?= date('d/m/Y', strtotime($pedido['fecha'])) ?></p>
    </div>
    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php while($item = $detalles->fetch_assoc()): ?>
            <tr>
                <td><?= $item['nombre'] ?></td>
                <td><?= $item['cantidad'] ?></td>
                <td>U$S <?= number_format($item['precio'], 2) ?></td>
                <td>U$S <?= number_format($item['precio'] * $item['cantidad'], 2) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <div class="total">
        <strong>Total: U$S <?= number_format($pedido['total'], 2) ?></strong>
    </div>
</body>
</html>
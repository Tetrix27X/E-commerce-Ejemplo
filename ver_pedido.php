<?php
include "config/db.php";
include "includes/header.php";

if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit;
}

$pedido_id = intval($_GET['id']);
$user_id = $_SESSION['user']['id'];

// 1. Verificar que el pedido pertenezca al usuario (Seguridad)
$check = $conn->prepare("SELECT id FROM pedidos WHERE id = ? AND usuario_id = ?");
$check->bind_param("ii", $pedido_id, $user_id);
$check->execute();
if ($check->get_result()->num_rows === 0) {
    die("Pedido no encontrado o no tienes permiso para verlo.");
}

// 2. Consultar los productos de este pedido
$query = "SELECT pd.*, p.nombre, p.imagen 
          FROM pedido_detalle pd 
          JOIN productos p ON pd.producto_id = p.id 
          WHERE pd.pedido_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $pedido_id);
$stmt->execute();
$resultado = $stmt->get_result();

$productos = [];
while ($fila = $resultado->fetch_assoc()) {
    $productos[] = $fila;
}

// 3. LÓGICA DE REDIRECCIÓN INTELIGENTE
if (count($productos) === 1) {
    // Si es un solo producto, redirigir a la página del producto
    header("Location: producto.php?id=" . $productos[0]['producto_id']);
    exit;
}
?>

<main class="container" style="margin-top: 40px;">
    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 30px;">
        <a href="mis_pedidos.php" style="color: var(--text-main); font-size: 1.2rem;"><i class="fas fa-arrow-left"></i></a>
        <h1>Detalle del Pedido #<?= $pedido_id ?></h1>
    </div>

    <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: var(--shadow);">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead style="background: #f8fafc; border-bottom: 1px solid #eee;">
                <tr>
                    <th style="padding: 20px;">Producto</th>
                    <th style="padding: 20px;">Cantidad</th>
                    <th style="padding: 20px;">Precio Unitario</th>
                    <th style="padding: 20px;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $p): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 20px; display: flex; align-items: center; gap: 15px;">
                            <img src="<?= htmlspecialchars($p['imagen']) ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                            <span style="font-weight: 600;"><?= htmlspecialchars($p['nombre']) ?></span>
                        </td>
                        <td style="padding: 20px;"><?= $p['cantidad'] ?></td>
                        <td style="padding: 20px;">U$S <?= number_format($p['precio'], 2) ?></td>
                        <td style="padding: 20px; font-weight: 700;">U$S <?= number_format($p['precio'] * $p['cantidad'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>


<footer style="margin-top: 50px; padding: 40px 0; background: white; border-top: 1px solid #e2e8f0; text-align: center;">
    <p style="color: var(--text-muted); font-size: 14px;">
        &copy; <?= date('Y') ?> TheWebDealer - Todos los derechos reservados.
    </p>

    <script src="assets/js/app.js"></script>

</body>
</html>
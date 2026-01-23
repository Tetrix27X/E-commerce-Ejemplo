<?php
include "config/db.php";
include "includes/header.php";

// 1. Obtener y validar el ID
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

// 2. Consultar el producto de forma segura
$stmt = $conn->prepare("SELECT * FROM productos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    echo "<div class='container'><h2>Producto no encontrado</h2></div>";
    exit;
}

$p = $resultado->fetch_assoc();
?>

<main class="container">
    <div class="product-detail-grid">
        <div class="product-image-large">
            <img src="<?= htmlspecialchars($p['imagen']) ?>" alt="<?= htmlspecialchars($p['nombre']) ?>">
        </div>

        <div class="product-purchase-box">
            <span class="status-label">Nuevo  |  +100 vendidos</span>
            <h1><?= htmlspecialchars($p['nombre']) ?></h1>
            
            <div class="price-section">
                <span class="currency">U$S</span>
                <span class="main-price"><?= number_format($p['precio'], 2) ?></span>
            </div>

            <p class="stock-info">
                Stock disponible: <strong><?= $p['stock'] ?> unidades</strong>
            </p>

            <div class="delivery-info">
                <p><i class="fas fa-truck"></i> Envío gratis a todo el país</p>
                <p class="subtext">Llega gratis mañana</p>
            </div>

            <div class="purchase-actions" style="display: flex; flex-direction: column; gap: 10px; margin-top: 20px;">
                
                <form action="acciones.php" method="POST" style="box-shadow: none; padding: 0;">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <input type="hidden" name="accion" value="agregar">
                    <button type="submit" class="btn-secondary" style="width: 100%; padding: 15px; background: #e3edfb; color: #3483fa; border: none; font-weight: 600; cursor: pointer; border-radius: 6px; transition: 0.3s;">
                        <i class="fas fa-cart-plus"></i> Agregar al carrito
                    </button>
                </form>

                <form action="acciones.php" method="POST" style="box-shadow: none; padding: 0;">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <input type="hidden" name="accion" value="comprar_ahora">
                    <button type="submit" class="btn" style="width: 100%; padding: 15px; font-weight: 600;">
                        Comprar ahora
                    </button>
                </form>
            </div>

            <div class="seller-info" style="margin-top: 20px;">
                <p>Vendido por <strong>TiendaPro</strong></p>
                <p class="subtext">MercadoLíder Platinum</p>
            </div>
        </div>
    </div>

    <div class="product-description" style="margin-top: 40px; background: white; padding: 30px; border-radius: 8px;">
        <h2>Descripción</h2>
        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        <p style="line-height: 1.6; color: #666;"><?= nl2br(htmlspecialchars($p['descripcion'])) ?></p>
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
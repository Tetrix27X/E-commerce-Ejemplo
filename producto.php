<?php
include "config/db.php";
include "includes/header.php";

// 1. Obtener y validar el ID
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

// 2. Consultar el producto de forma segura (añadimos categoría para el diseño)
$stmt = $conn->prepare("SELECT p.*, c.nombre as categoria_nombre FROM productos p LEFT JOIN categorias c ON p.categoria_id = c.id WHERE p.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    echo "<div class='container' style='margin-top:50px;'><h2>Producto no encontrado</h2><a href='index.php'>Volver al inicio</a></div>";
    exit;
}

$p = $resultado->fetch_assoc();

// --- LÓGICA DE PRECIO ---
$tiene_descuento = isset($p['descuento']) && $p['descuento'] > 0;
$precio_final = $tiene_descuento ? $p['precio'] - ($p['precio'] * ($p['descuento'] / 100)) : $p['precio'];
?>

<main class="container" style="margin-top: 30px; min-height: 80vh;">

    <?php if (isset($_GET['error']) && $_GET['error'] === 'sin_stock'): ?>
        <div style="background: #fee2e2; color: #ef4444; padding: 15px; border-radius: 12px; border: 1px solid #fca5a5; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-weight: 600; animation: fadeIn 0.4s;">
            <i class="fas fa-exclamation-circle"></i>
            <span>Lo sentimos, no hay suficiente stock disponible.</span>
        </div>
    <?php endif; ?>

    <div class="product-detail-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px; background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
        
        <div class="product-image-large" style="text-align: center; background: #fafafa; border-radius: 15px; padding: 20px; display: flex; align-items: center; justify-content: center;">
            <img src="<?= htmlspecialchars($p['imagen']) ?>" alt="<?= htmlspecialchars($p['nombre']) ?>" style="max-width: 100%; height: auto; max-height: 500px; object-fit: contain;">
        </div>

        <div class="product-purchase-box">
            <span style="color: var(--primary); font-weight: 700; text-transform: uppercase; font-size: 0.75rem;"><?= htmlspecialchars($p['categoria_nombre'] ?? 'General') ?></span>
            <h1 style="font-size: 2rem; font-weight: 800; color: #1e293b; margin: 10px 0;"><?= htmlspecialchars($p['nombre']) ?></h1>
            
            <div class="price-section" style="margin: 20px 0;">
                <?php if ($tiene_descuento): ?>
                    <span style="background: #ef4444; color: white; padding: 4px 10px; border-radius: 6px; font-weight: 800; font-size: 14px;">-<?= $p['descuento'] ?>% OFF</span>
                    <p style="text-decoration: line-through; color: #94a3b8; font-size: 1.1rem; margin-top: 10px; margin-bottom: 0;">U$S <?= number_format($p['precio'], 2) ?></p>
                    <p style="color: #0f172a; font-size: 2.5rem; font-weight: 900; margin-top: -5px;">U$S <?= number_format($precio_final, 2) ?></p>
                <?php else: ?>
                    <p style="font-size: 2.5rem; font-weight: 900; color: #0f172a;">U$S <?= number_format($p['precio'], 2) ?></p>
                <?php endif; ?>
            </div>

            <div style="background: #f8fafc; padding: 15px; border-radius: 12px; margin-bottom: 25px;">
                <p style="margin: 0; color: #475569; font-size: 0.95rem;">
                    <i class="fas fa-boxes" style="color: var(--primary);"></i> Stock disponible: <strong><?= $p['stock'] ?> unidades</strong>
                </p>
                <?php if (isset($p['envio_gratis']) && $p['envio_gratis'] == 1): ?>
                    <p style="margin: 8px 0 0; color: #22c55e; font-weight: 700; font-size: 0.95rem;">
                        <i class="fas fa-truck-fast"></i> ¡Envío gratis a todo el país!
                    </p>
                <?php endif; ?>
            </div>

            <div class="purchase-actions" style="display: flex; flex-direction: column; gap: 12px;">
                <?php if ($p['stock'] > 0): ?>
                    <button type="button" onclick="agregarConAnimacion(this, <?= $p['id'] ?>)" style="width: 100%; padding: 18px; background: #e3edfb; color: #3483fa; border: none; font-weight: 700; cursor: pointer; border-radius: 12px; font-size: 1rem; transition: 0.3s; display: flex; align-items: center; justify-content: center; gap: 10px;">
                        <i class="fas fa-cart-plus icon-cart"></i>
                        <span class="text-btn">Agregar al carrito</span>
                        <i class="fas fa-check icon-check" style="display: none; transform: scale(0);"></i>
                    </button>

                    <form action="acciones.php" method="POST" style="box-shadow: none; padding: 0; margin: 0;">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <input type="hidden" name="accion" value="comprar_ahora">
                        <button type="submit" class="btn" style="width: 100%; padding: 18px; font-weight: 700; font-size: 1rem; border-radius: 12px; background: var(--primary); color: white; border: none; cursor: pointer;">
                            Comprar ahora
                        </button>
                    </form>
                <?php else: ?>
                    <button disabled style="width: 100%; padding: 18px; background: #f1f5f9; color: #94a3b8; border: 1px solid #e2e8f0; font-weight: 700; border-radius: 12px; cursor: not-allowed;">
                        PRODUCTO SIN STOCK
                    </button>
                <?php endif; ?>

                <a href="soporte.php?asunto=Consulta sobre: <?= urlencode($p['nombre']) ?>" style="text-align: center; text-decoration: none; color: #64748b; font-size: 0.9rem; font-weight: 600; margin-top: 10px;">
                    <i class="fas fa-question-circle"></i> ¿Tienes alguna duda? Pregúntanos
                </a>
            </div>
        </div>
    </div>

    <div style="margin-top: 40px; background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
        <h2 style="font-weight: 800; color: #1e293b; margin-bottom: 20px;">Descripción del producto</h2>
        <div style="line-height: 1.8; color: #475569; font-size: 1.1rem;">
            <?= nl2br(htmlspecialchars($p['description'] ?? $p['descripcion'])) ?>
        </div>
    </div>
</main>

<script>
function agregarConAnimacion(btn, id) {
    btn.style.pointerEvents = "none";
    const textBtn = btn.querySelector('.text-btn');
    const iconCart = btn.querySelector('.icon-cart');
    const iconCheck = btn.querySelector('.icon-check');

    const data = new FormData();
    data.append('id', id);
    data.append('accion', 'agregar');
    data.append('ajax', '1');

    fetch('acciones.php', { method: 'POST', body: data })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'error') {
            if (data.message === 'login_required') window.location.href = 'auth/login.php?msg=debes_loguearte';
            if (data.message === 'no_stock') alert("¡Vaya! No queda más stock.");
            btn.style.pointerEvents = "auto";
            return;
        }

        const badge = document.getElementById('cart-count-badge');
        if(badge) {
            badge.innerText = data.total_items;
            badge.setAttribute('data-count', data.total_items);
            badge.style.display = "block";
        }

        // Estética de éxito
        btn.style.background = "#dcfce7";
        btn.style.color = "#166534";
        textBtn.innerText = "¡Agregado!";
        iconCart.style.display = "none";
        iconCheck.style.display = "block";
        setTimeout(() => iconCheck.style.transform = "scale(1.2)", 10);

        setTimeout(() => {
            btn.style.background = "#e3edfb";
            btn.style.color = "#3483fa";
            textBtn.innerText = "Agregar al carrito";
            iconCheck.style.transform = "scale(0)";
            setTimeout(() => {
                iconCheck.style.display = "none";
                iconCart.style.display = "block";
                btn.style.pointerEvents = "auto";
            }, 200);
        }, 2000);
    });
}
</script>

<footer style="margin-top: 50px; padding: 40px 0; background: white; border-top: 1px solid #e2e8f0; text-align: center;">
    <p style="color: var(--text-muted); font-size: 14px;">
        &copy; <?= date('Y') ?> TheWebDealer - Todos los derechos reservados.
    </p>
</footer>

<script src="assets/js/app.js"></script>
</body>
</html>
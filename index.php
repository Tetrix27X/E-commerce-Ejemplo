<?php
include "config/db.php";
include "includes/header.php"; 

// 1. Lógica de Búsqueda
$termino = isset($_GET['buscar']) ? $_GET['buscar'] : '';

if ($termino != '') {
    // Buscamos coincidencia en nombre o descripción
    $stmt = $conn->prepare("SELECT * FROM productos WHERE nombre LIKE ? OR descripcion LIKE ?");
    $likeTermino = "%$termino%";
    $stmt->bind_param("ss", $likeTermino, $likeTermino);
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    // Si no hay búsqueda, traemos todo
    $query = "SELECT * FROM productos";
    $resultado = $conn->query($query);
}
?>

<main class="container">
    <section class="hero-section" style="padding: 40px 0; text-align: center;">
        <?php if ($termino != ''): ?>
            <h1 style="font-size: 2rem; font-weight: 800; letter-spacing: -1px;">
                Resultados para: "<?= htmlspecialchars($termino) ?>"
            </h1>
            <p style="color: var(--text-muted); margin-top: 10px;">
                Se encontraron <?= $resultado->num_rows ?> productos.
            </p>
        <?php else: ?>
            <h1 style="font-size: 2.5rem; font-weight: 800; letter-spacing: -1px;">Descubre lo último en tecnología</h1>
            <p style="color: var(--text-muted); margin-top: 10px;">Calidad premium con envío gratis a todo el país.</p>
        <?php endif; ?>
    </section>
    
    <div class="products-grid">
        <?php if ($resultado->num_rows > 0): ?>
            <?php while($p = $resultado->fetch_assoc()): ?>
                <div class="product-card">
                    <a href="producto.php?id=<?= $p['id'] ?>" style="text-decoration: none; color: inherit;">
                        <img src="<?= htmlspecialchars($p['imagen']) ?>" alt="<?= htmlspecialchars($p['nombre']) ?>">
                        <div class="product-info">
                            <span style="font-size: 12px; color: var(--success); font-weight: 700; text-transform: uppercase;">Envío Gratis</span>
                            <h3><?= htmlspecialchars($p['nombre']) ?></h3>
                            <p class="price">U$S <?= number_format($p['precio'], 2) ?></p>
                        </div>
                    </a>
                    
                    <div style="padding: 0 1.5rem 1.5rem 1.5rem;">
                        <form action="acciones.php" method="POST" style="box-shadow: none; padding: 0; background: none;">
                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <input type="hidden" name="accion" value="agregar">
                            <button type="submit" class="btn">
                                <i class="fas fa-cart-plus"></i> Agregar al carrito
                            </button>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 50px;">
                <i class="fas fa-search" style="font-size: 3rem; color: #ccc; margin-bottom: 20px;"></i>
                <h2>No encontramos productos que coincidan con tu búsqueda.</h2>
                <a href="index.php" style="color: var(--primary); text-decoration: none; font-weight: 600;">Ver todos los productos</a>
            </div>
        <?php endif; ?>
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
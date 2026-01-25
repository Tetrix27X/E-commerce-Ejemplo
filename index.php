<?php
include "config/db.php";
include "includes/header.php"; 

// 1. Capturar parámetros
$termino = isset($_GET['buscar']) ? $_GET['buscar'] : '';
$cat_id = isset($_GET['cat']) ? intval($_GET['cat']) : null;

// 2. Consulta dinámica
$query = "SELECT * FROM productos WHERE 1=1";
if ($termino != '') {
    $query .= " AND (nombre LIKE ? OR descripcion LIKE ?)";
}
if ($cat_id) {
    $query .= " AND categoria_id = $cat_id";
}

// 3. Ejecutar consulta
if ($termino != '') {
    $stmt = $conn->prepare($query);
    $likeTermino = "%$termino%";
    $stmt->bind_param("ss", $likeTermino, $likeTermino);
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    $resultado = $conn->query($query);
}

// 4. Traer categorías
$res_cats = $conn->query("SELECT * FROM categorias");
?>

<main class="container" style="margin-top: 40px; min-height: 70vh;">
    
    <div style="text-align: center; margin-bottom: 30px;">
        <?php if ($termino != ''): ?>
            <h2 style="font-size: 1.8rem; font-weight: 800;">Resultados para: "<?= htmlspecialchars($termino) ?>"</h2>
            <p style="color: #64748b;">Se encontraron <?= $resultado->num_rows ?> productos.</p>
        <?php else: ?>
            <h1 style="font-size: 2.5rem; font-weight: 800; color: #1e293b;">Bienvenido a TiendaPro</h1>
            <p style="color: #64748b; font-size: 1.1rem;">Explora nuestro catálogo exclusivo.</p>
        <?php endif; ?>
    </div>

    <div style="margin-bottom: 50px; display: flex; justify-content: center; align-items: center; gap: 10px; flex-wrap: wrap;">
        <a href="index.php" style="text-decoration: none; padding: 10px 25px; border-radius: 50px; background: <?= !$cat_id ? 'var(--primary)' : '#f1f5f9' ?>; color: <?= !$cat_id ? 'white' : '#64748b' ?>; font-weight: 600; font-size: 0.9rem; border: 1px solid <?= !$cat_id ? 'var(--primary)' : '#e2e8f0' ?>; transition: 0.3s;">
            Todas
        </a>
        
        <?php 
        $contador = 0;
        $limite = 4; 
        $restantes = [];
        while($cat = $res_cats->fetch_assoc()): 
            if($contador < $limite): 
        ?>
            <a href="index.php?cat=<?= $cat['id'] ?>" 
               style="text-decoration: none; padding: 10px 25px; border-radius: 50px; background: <?= $cat_id == $cat['id'] ? 'var(--primary)' : '#f1f5f9' ?>; color: <?= $cat_id == $cat['id'] ? 'white' : '#64748b' ?>; font-weight: 600; font-size: 0.9rem; border: 1px solid <?= $cat_id == $cat['id'] ? 'var(--primary)' : '#e2e8f0' ?>; transition: 0.3s;">
                <?= htmlspecialchars($cat['nombre']) ?>
            </a>
        <?php else: $restantes[] = $cat; endif; $contador++; endwhile; ?>

        <?php if (count($restantes) > 0): ?>
            <div style="position: relative; display: inline-block;">
                <button onclick="toggleMenu()" style="cursor: pointer; width: 42px; height: 42px; border-radius: 50%; background: #f1f5f9; color: #64748b; font-weight: 800; border: 1px solid #e2e8f0; transition: 0.3s; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-plus"></i>
                </button>
                <div id="dropdown-cats" style="display: none; position: absolute; top: 55px; right: 0; background: white; min-width: 220px; box-shadow: 0 15px 35px rgba(0,0,0,0.15); border-radius: 15px; z-index: 1000; border: 1px solid #f1f5f9; padding: 10px;">
                    <p style="margin: 5px 15px 10px; font-size: 0.75rem; color: #94a3b8; font-weight: 700; text-transform: uppercase;">Más categorías</p>
                    <?php foreach($restantes as $extra): ?>
                        <a href="index.php?cat=<?= $extra['id'] ?>" style="display: block; padding: 12px 15px; text-decoration: none; color: #475569; font-size: 0.95rem; border-radius: 10px; transition: 0.2s; font-weight: 500;" onmouseover="this.style.background='#f1f5f9'; this.style.color='var(--primary)'" onmouseout="this.style.background='transparent'; this.style.color='#475569'">
                            <?= htmlspecialchars($extra['nombre']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <section>
        <?php if ($resultado->num_rows > 0): ?>
            <div class="product-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px;">
                <?php while($p = $resultado->fetch_assoc()): 
                    $tiene_descuento = isset($p['descuento']) && $p['descuento'] > 0;
                    $precio_final = $tiene_descuento ? $p['precio'] - ($p['precio'] * ($p['descuento'] / 100)) : $p['precio'];
                ?>
                    <div class="product-card-nueva" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 20px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; transition: transform 0.3s ease;">
                        <div style="position: relative;">
                            <?php if ($tiene_descuento): ?>
                                <span style="position: absolute; top: 15px; left: 15px; background: #ef4444; color: white; padding: 4px 10px; border-radius: 8px; font-weight: 700; font-size: 12px; z-index: 10;">
                                    -<?= $p['descuento'] ?>%
                                </span>
                            <?php endif; ?>
                            <a href="producto.php?id=<?= $p['id'] ?>">
                                <img src="<?= htmlspecialchars($p['imagen']) ?>" style="width: 100%; height: 250px; object-fit: contain; padding: 20px; background: #fafafa;">
                            </a>
                        </div>
                        <div style="padding: 20px;">
                            <?php if (isset($p['envio_gratis']) && $p['envio_gratis'] == 1): ?>
                                <span style="font-size: 10px; color: #22c55e; font-weight: 800; text-transform: uppercase; margin-bottom: 5px; display: block;">
                                    <i class="fas fa-truck"></i> Envío Gratis
                                </span>
                            <?php endif; ?>
                            <h3 style="margin: 0 0 15px 0; font-size: 1.1rem; color: #334155; height: 2.8rem; overflow: hidden; line-height: 1.4; font-weight: 700;">
                                <?= htmlspecialchars($p['nombre']) ?>
                            </h3>
                            <div style="display: flex; align-items: center; justify-content: space-between;">
                                <div>
                                    <?php if ($tiene_descuento): ?>
                                        <span style="text-decoration: line-through; color: #94a3b8; font-size: 0.85rem; display: block;">U$S <?= number_format($p['precio'], 2) ?></span>
                                        <span style="color: #0f172a; font-weight: 800; font-size: 1.3rem;">U$S <?= number_format($precio_final, 2) ?></span>
                                    <?php else: ?>
                                        <span style="font-weight: 800; font-size: 1.3rem; color: #0f172a;">U$S <?= number_format($p['precio'], 2) ?></span>
                                    <?php endif; ?>
                                </div>
                                
                                <button type="button" 
                                        onclick="agregarConAnimacion(this, <?= $p['id'] ?>)" 
                                        style="background: var(--primary); color: white; border: none; width: 45px; height: 45px; border-radius: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); box-shadow: 0 4px 12px rgba(0,0,0,0.1); position: relative;">
                                    <i class="fas fa-cart-plus" style="transition: 0.3s;"></i>
                                    <i class="fas fa-check" style="position: absolute; display: none; transform: scale(0);"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 80px 20px;">
                <i class="fas fa-search" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 20px;"></i>
                <h2>No se encontraron productos.</h2>
                <a href="index.php" style="color: var(--primary); font-weight: 600;">Limpiar filtros</a>
            </div>
        <?php endif; ?>
    </section>
</main>

<footer style="margin-top: 50px; padding: 40px 0; background: white; border-top: 1px solid #e2e8f0; text-align: center;">
    <div style="margin-bottom: 15px;">
        <a href="<?= $base_url ?>/soporte.php" style="color: #64748b; text-decoration: none; font-size: 14px; font-weight: 600;">
            <i class="fas fa-headset"></i> Centro de Soporte
        </a>
    </div>
    <p style="color: var(--text-muted); font-size: 14px;">
        &copy; <?= date('Y') ?> TheWebDealer - Todos los derechos reservados.
    </p>
</footer>

<script>
// Mantener funciones existentes (toggleMenu y agregarConAnimacion)
function toggleMenu() {
    var menu = document.getElementById("dropdown-cats");
    menu.style.display = (menu.style.display === "none" || menu.style.display === "") ? "block" : "none";
}

function agregarConAnimacion(btn, id) {
    btn.style.pointerEvents = "none"; 
    const data = new FormData();
    data.append('id', id);
    data.append('accion', 'agregar');
    data.append('ajax', '1');

    fetch('acciones.php', { method: 'POST', body: data })
    .then(response => response.json()) 
    .then(data => {
        if (data.status === 'error') {
            if (data.message === 'login_required') {
                window.location.href = 'auth/login.php?msg=debes_loguearte';
            } else if (data.message === 'no_stock') {
                alert("¡Vaya! Ya no queda más stock disponible.");
            }
            btn.style.pointerEvents = "auto";
            return;
        }

        const contadorNav = document.getElementById('cart-count-badge');
        if (contadorNav) {
            contadorNav.innerText = data.total_items;
            contadorNav.setAttribute('data-count', data.total_items);
            contadorNav.style.display = "block";
        }

        const iconCart = btn.querySelector('.fa-cart-plus');
        const iconCheck = btn.querySelector('.fa-check');
        btn.style.background = "#22c55e"; 
        iconCart.style.display = "none";
        iconCheck.style.display = "block";
        setTimeout(() => { iconCheck.style.transform = "scale(1.2)"; }, 10);

        setTimeout(() => {
            btn.style.background = "var(--primary)";
            iconCheck.style.transform = "scale(0)";
            setTimeout(() => {
                iconCheck.style.display = "none";
                iconCart.style.display = "block";
                btn.style.pointerEvents = "auto";
            }, 200);
        }, 1500);
    })
    .catch(error => {
        console.error('Error:', error);
        btn.style.pointerEvents = "auto";
    });
}

window.onclick = function(event) {
    if (!event.target.closest('button') && !event.target.closest('#dropdown-cats')) {
        const dropdown = document.getElementById("dropdown-cats");
        if(dropdown) dropdown.style.display = "none";
    }
}
</script>

<style>
    .product-card-nueva:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
</style>
<script src="assets/js/app.js"></script>
</body>
</html>
<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include "../config/db.php";

// SEGURIDAD: Solo admin
if (!isset($_SESSION['user']) || ($_SESSION['user']['rol'] ?? '') !== 'admin') {
    header("Location: ../index.php"); exit;
}

// --- LÓGICA DE PRODUCTOS ---

// 1. Guardar Producto
if (isset($_POST['btnGuardar'])) {
    $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $cat_id = $_POST['categoria_id'];
    $desc = mysqli_real_escape_string($conn, $_POST['descripcion']);
    $descuento = isset($_POST['descuento']) ? intval($_POST['descuento']) : 0;
    $envio_gratis = isset($_POST['envio_gratis']) ? 1 : 0;

    // Config Cloudinary
    $cloudName = "dh5hw8gse"; 
    $uploadPreset = "tienda_preset";
    $file = $_FILES['imagen']['tmp_name'];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://api.cloudinary.com/v1_1/$cloudName/image/upload");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, ['file' => new CURLFile($file), 'upload_preset' => $uploadPreset]);
    $res = json_decode(curl_exec($ch), true);
    curl_close($ch);

    $url = $res['secure_url'] ?? '';

    if ($url) {
        // AGREGADO: descuento y envio_gratis al INSERT
        $sql = "INSERT INTO productos (nombre, descripcion, precio, stock, imagen, categoria_id, descuento, envio_gratis) 
                VALUES ('$nombre', '$desc', '$precio', '$stock', '$url', '$cat_id', '$descuento', '$envio_gratis')";
        $conn->query($sql);
        header("Location: productos.php?res=ok"); exit;
    }
}

// 2. Eliminar
if (isset($_GET['confirmar_eliminar'])) {
    $id = intval($_GET['confirmar_eliminar']);
    $conn->query("DELETE FROM productos WHERE id = $id");
    header("Location: productos.php?res=del"); exit;
}

$categorias = $conn->query("SELECT * FROM categorias ORDER BY nombre ASC");
$productos = $conn->query("SELECT p.*, c.nombre as cat_nombre FROM productos p LEFT JOIN categorias c ON p.categoria_id = c.id ORDER BY p.id DESC");

include "../includes/header.php"; 
?>

<style>
    .modal-overlay {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(4px);
        display: none; align-items: center; justify-content: center; z-index: 9999;
    }
    .modal-content { background: white; padding: 30px; border-radius: 20px; text-align: center; max-width: 400px; width: 90%; }
    .btn-confirm { background: #ef4444; color: white; padding: 12px 20px; border-radius: 10px; text-decoration: none; font-weight: 600; flex: 1; }
    .btn-cancel { background: #f1f5f9; color: #475569; padding: 12px 20px; border-radius: 10px; cursor: pointer; border: none; font-weight: 600; flex: 1; }
    .btn-edit-icon { color: #2563eb; font-size: 18px; margin-right: 15px; text-decoration: none; transition: 0.2s; }
    .btn-edit-icon:hover { color: #1d4ed8; }
</style>

<main class="container profile-main">
    <div class="profile-card">
        <div class="profile-header">
            <h2 class="title-bold">Gestión de Productos</h2>
            <a href="index.php" class="btn-secondary" style="text-decoration: none;"><i class="fas fa-arrow-left"></i> Volver</a>
        </div>

        <form action="productos.php" method="POST" enctype="multipart/form-data" style="background: #f8fafc; padding: 25px; border-radius: 15px; margin-bottom: 30px; display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div style="grid-column: span 2;">
                <label class="profile-label">Imagen del Producto</label>
                <input type="file" name="imagen" required class="input-profile" style="background: white;">
            </div>
            
            <input type="text" name="nombre" placeholder="Nombre del producto" required class="input-profile">
            
            <select name="categoria_id" class="input-profile" required style="background: white;">
                <option value="">Seleccionar Categoría</option>
                <?php while($c = $categorias->fetch_assoc()): ?>
                    <option value="<?= $c['id'] ?>"><?= $c['nombre'] ?></option>
                <?php endwhile; ?>
            </select>
            
            <input type="number" step="0.01" name="precio" placeholder="Precio Original (U$S)" required class="input-profile">
            <input type="number" name="stock" placeholder="Stock Inicial" required class="input-profile">

            <input type="number" name="descuento" placeholder="Descuento (%)" min="0" max="99" class="input-profile">
            <div style="display: flex; align-items: center; background: white; padding: 0 15px; border-radius: 10px; border: 1px solid #e2e8f0;">
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 14px; color: #475569;">
                    <input type="checkbox" name="envio_gratis" value="1"> ¿Envío Gratis?
                </label>
            </div>

            <textarea name="descripcion" placeholder="Breve descripción del producto..." class="input-profile" style="grid-column: span 2; background: white;"></textarea>
            
            <button type="submit" name="btnGuardar" class="btn-primary" style="grid-column: span 2;">Publicar Producto</button>
        </form>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #f1f5f9; text-align: left;">
                        <th style="padding: 10px; font-size: 12px;">FOTO</th>
                        <th style="padding: 10px; font-size: 12px;">PRODUCTO</th>
                        <th style="padding: 10px; font-size: 12px; text-align: right;">ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($p = $productos->fetch_assoc()): ?>
                    <tr style="border-bottom: 1px solid #f8fafc;">
                        <td style="padding: 10px;"><img src="<?= $p['imagen'] ?>" style="width: 45px; height: 45px; object-fit: cover; border-radius: 8px;"></td>
                        <td style="padding: 10px;">
                            <strong><?= $p['nombre'] ?></strong>
                            <?php if($p['descuento'] > 0): ?>
                                <span style="background: #fee2e2; color: #ef4444; font-size: 10px; padding: 2px 6px; border-radius: 4px; margin-left: 5px;">-<?= $p['descuento'] ?>%</span>
                            <?php endif; ?><br>
                            <small style="color: #64748b;"><?= $p['cat_nombre'] ?? 'Sin categoría' ?></small>
                        </td>
                        <td style="padding: 10px; text-align: right; display: flex; justify-content: flex-end; align-items: center;">
                            <a href="edit_product.php?id=<?= $p['id'] ?>" class="btn-edit-icon" title="Editar Producto">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button onclick="abrirModal(<?= $p['id'] ?>, '<?= addslashes($p['nombre']) ?>')" style="color: #ef4444; background:none; border:none; cursor:pointer; font-size: 18px;" title="Eliminar Producto">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<div id="modalEliminar" class="modal-overlay">
    <div class="modal-content">
        <h3>¿Eliminar producto?</h3>
        <p id="txtModal" style="color: #64748b; margin-top: 10px;"></p>
        <div style="display: flex; gap: 10px; margin-top: 25px;">
            <button class="btn-cancel" onclick="cerrarModal()">Cancelar</button>
            <a id="btnConfirmar" href="#" class="btn-confirm">Eliminar</a>
        </div>
    </div>
</div>

<script>
    function abrirModal(id, nombre) {
        document.getElementById('txtModal').innerHTML = 'Vas a eliminar <strong>' + nombre + '</strong>.';
        document.getElementById('btnConfirmar').href = 'productos.php?confirmar_eliminar=' + id;
        document.getElementById('modalEliminar').style.display = 'flex';
    }
    function cerrarModal() { document.getElementById('modalEliminar').style.display = 'none'; }
</script>

<footer style="margin-top: 50px; padding: 40px 0; background: white; border-top: 1px solid #e2e8f0; text-align: center;">
    <p style="color: var(--text-muted); font-size: 14px;">
        &copy; <?= date('Y') ?> TheWebDealer - Todos los derechos reservados.
    </p>
</footer>

<script src="../assets/js/app.js"></script>
</body>
</html>
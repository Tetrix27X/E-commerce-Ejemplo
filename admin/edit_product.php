<?php
session_start();
include "../config/db.php";

// SEGURIDAD: Solo admin
if (!isset($_SESSION['user']) || $_SESSION['user']['rol'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: productos.php");
    exit;
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM productos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$producto = $stmt->get_result()->fetch_assoc();

if (!$producto) { die("Producto no encontrado."); }

include "../includes/header.php";
?>

<main class="container" style="margin-top: 50px; max-width: 700px;">
    <div class="profile-card">
        <h2 class="title-bold">Editar Producto</h2>
        <p style="color: var(--text-muted); margin-bottom: 25px;">Modifica la información o actualiza la imagen en Cloudinary.</p>

        <form action="update_product_process.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $producto['id'] ?>">

            <div class="form-group" style="text-align: center; background: #f1f5f9; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                <label class="profile-label" style="display: block; margin-bottom: 10px;">Imagen Actual</label>
                <img src="<?= $producto['imagen'] ?>" style="width: 150px; height: 150px; object-fit: cover; border-radius: 8px; border: 2px solid white; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            </div>

            <div class="form-group">
                <label class="profile-label">Cambiar Imagen (Opcional)</label>
                <input type="file" name="nueva_imagen" class="input-profile" accept="image/*" style="padding: 10px;">
                <small style="color: #64748b;">Si no seleccionas nada, se mantendrá la imagen actual.</small>
            </div>

            <div class="form-group">
                <label class="profile-label">Nombre del Producto</label>
                <input type="text" name="nombre" class="input-profile" value="<?= htmlspecialchars($producto['nombre']) ?>" required>
            </div>

            <div class="profile-grid">
                <div>
                    <label class="profile-label">Precio (U$S)</label>
                    <input type="number" step="0.01" name="precio" class="input-profile" value="<?= $producto['precio'] ?>" required>
                </div>
                <div>
                    <label class="profile-label">Descuento (%)</label>
                    <input type="number" name="descuento" class="input-profile" value="<?= $producto['descuento'] ?? 0 ?>" min="0" max="99">
                </div>
            </div>

            <div class="form-group" style="margin-top: 15px;">
                <label class="profile-label">Stock Disponible</label>
                <input type="number" name="stock" class="input-profile" value="<?= $producto['stock'] ?>" required>
            </div>

            <div class="form-group">
                <label class="profile-label">Descripción</label>
                <textarea name="descripcion" class="input-profile" rows="4"><?= htmlspecialchars($producto['descripcion']) ?></textarea>
            </div>

            <div class="form-group" style="background: #f8fafc; padding: 15px; border-radius: 8px; border: 1px solid #e2e8f0;">
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                    <input type="checkbox" name="envio_gratis" value="1" <?= ($producto['envio_gratis'] == 1) ? 'checked' : '' ?> style="width: 18px; height: 18px;">
                    <span style="font-weight: 600; color: #1e293b;">Ofrecer Envío Gratis</span>
                </label>
            </div>

            <div style="margin-top: 30px; display: flex; gap: 10px;">
                <button type="submit" class="btn" style="flex: 1;">Guardar Cambios</button>
                <a href="productos.php" class="btn-secondary" style="flex: 1; text-align: center; text-decoration: none; line-height: 40px;">Cancelar</a>
            </div>
        </form>
    </div>
</main>
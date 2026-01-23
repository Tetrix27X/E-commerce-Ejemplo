<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "../config/db.php";

// SEGURIDAD: Solo admin
if (!isset($_SESSION['user']) || $_SESSION['user']['rol'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// --- LÓGICA DE ACCIONES ---

// 1. Agregar Categoría
if (isset($_POST['btnAgregar'])) {
    $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
    if (!empty($nombre)) {
        $sql = "INSERT INTO categorias (nombre) VALUES ('$nombre')";
        if ($conn->query($sql)) {
            header("Location: categorias.php?res=Agregada");
        }
    }
}

// 2. Eliminar Categoría
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $sql = "DELETE FROM categorias WHERE id = $id";
    if ($conn->query($sql)) {
        header("Location: categorias.php?res=Eliminada");
    }
}

// --- OBTENER DATOS ---
$query = "SELECT * FROM categorias ORDER BY id DESC";
$resultado = $conn->query($query);

include "../includes/header.php"; 
?>

<main class="container profile-main">
    <div class="profile-card">
        
        <div class="profile-header">
            <h2 class="title-bold">Gestionar Categorías</h2>
            <a href="index.php" class="btn-secondary" style="text-decoration: none; font-size: 13px;">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>

        <div style="background: #f8fafc; padding: 20px; border-radius: 15px; margin-bottom: 30px;">
            <form action="categorias.php" method="POST" style="display: flex; gap: 10px; align-items: flex-end;">
                <div style="flex: 1;">
                    <label class="profile-label">Nombre de la Categoría</label>
                    <input type="text" name="nombre" class="input-profile" placeholder="Ej: Hardware, Ropa..." required style="background: white; border: 1px solid #e2e8f0; padding-left: 10px;">
                </div>
                <button type="submit" name="btnAgregar" class="btn-primary" style="padding: 12px 25px; flex: none; width: auto;">
                    Agregar
                </button>
            </form>
        </div>

        <div class="form-group">
            <label class="profile-label">Categorías Existentes</label>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
                    <thead>
                        <tr style="border-bottom: 2px solid #f1f5f9; text-align: left;">
                            <th style="padding: 10px; font-size: 12px; color: #94a3b8;">ID</th>
                            <th style="padding: 10px; font-size: 12px; color: #94a3b8;">NOMBRE</th>
                            <th style="padding: 10px; font-size: 12px; color: #94a3b8; text-align: right;">ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $resultado->fetch_assoc()): ?>
                        <tr style="border-bottom: 1px solid #f8fafc;">
                            <td style="padding: 15px 10px; font-size: 14px; color: #64748b;">#<?= $row['id'] ?></td>
                            <td style="padding: 15px 10px; font-weight: 600; color: #1e293b;"><?= $row['nombre'] ?></td>
                            <td style="padding: 15px 10px; text-align: right;">
                                <a href="categorias.php?eliminar=<?= $row['id'] ?>" 
                                   onclick="return confirm('¿Eliminar esta categoría? Los productos asociados podrían quedar huérfanos.')"
                                   style="color: #ef4444; text-decoration: none; font-weight: 700; font-size: 13px;">
                                    <i class="fas fa-trash"></i> Borrar
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</main>
<footer style="margin-top: 50px; padding: 40px 0; background: white; border-top: 1px solid #e2e8f0; text-align: center;">
    <p style="color: var(--text-muted); font-size: 14px;">
        &copy; <?= date('Y') ?> TheWebDealer - Todos los derechos reservados.
    </p>
</footer>
<?php 
// Nota: No incluimos footer si no existe
?>
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "../config/db.php";

// SEGURIDAD: Solo admin (usando el fix del operador ?? que vimos)
if (!isset($_SESSION['user']) || ($_SESSION['user']['rol'] ?? '') !== 'admin') {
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
            exit;
        }
    }
}

// 2. Eliminar Categoría (Modificado para recibir confirmación)
if (isset($_GET['confirmar_eliminar'])) {
    $id = intval($_GET['confirmar_eliminar']);
    $sql = "DELETE FROM categorias WHERE id = $id";
    if ($conn->query($sql)) {
        header("Location: categorias.php?res=Eliminada");
        exit;
    }
}

// --- OBTENER DATOS ---
$query = "SELECT * FROM categorias ORDER BY id DESC";
$resultado = $conn->query($query);

include "../includes/header.php"; 
?>

<style>
    .modal-overlay {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(15, 23, 42, 0.7); /* Azul oscuro traslúcido */
        backdrop-filter: blur(4px); /* Efecto de desenfoque */
        display: none; align-items: center; justify-content: center; z-index: 9999;
        animation: fadeIn 0.3s ease;
    }
    .modal-content {
        background: white; padding: 30px; border-radius: 20px; text-align: center;
        max-width: 420px; width: 90%; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
    }
    .modal-icon {
        font-size: 50px; color: #ef4444; margin-bottom: 15px;
    }
    .modal-buttons { display: flex; gap: 12px; justify-content: center; margin-top: 25px; }
    .btn-confirm { background: #ef4444; color: white; padding: 12px 20px; border-radius: 10px; text-decoration: none; font-weight: 600; flex: 1; }
    .btn-cancel { background: #f1f5f9; color: #475569; padding: 12px 20px; border-radius: 10px; cursor: pointer; border: none; font-weight: 600; flex: 1; }
    
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
</style>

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
                                <button onclick="abrirModal(<?= $row['id'] ?>, '<?= addslashes($row['nombre']) ?>')" 
                                        style="color: #ef4444; background: none; border: none; cursor: pointer; font-weight: 700; font-size: 13px;">
                                    <i class="fas fa-trash"></i> Borrar
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<div id="modalEliminar" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-icon"><i class="fas fa-exclamation-circle"></i></div>
        <h3 style="color: #1e293b; margin-bottom: 10px;">¿Eliminar categoría?</h3>
        <p style="color: #64748b; font-size: 14px;">Estás por borrar <strong id="nombreCatModal"></strong>. <br>Los productos asociados podrían quedar sin categoría.</p>
        
        <div class="modal-buttons">
            <button class="btn-cancel" onclick="cerrarModal()">Cancelar</button>
            <a id="linkConfirmar" href="#" class="btn-confirm">Eliminar</a>
        </div>
    </div>
</div>

<script>
    function abrirModal(id, nombre) {
        document.getElementById('nombreCatModal').innerText = nombre;
        document.getElementById('linkConfirmar').href = 'categorias.php?confirmar_eliminar=' + id;
        document.getElementById('modalEliminar').style.display = 'flex';
    }

    function cerrarModal() {
        document.getElementById('modalEliminar').style.display = 'none';
    }

    // Cerrar si hacen clic fuera del cuadro blanco
    window.onclick = function(event) {
        let modal = document.getElementById('modalEliminar');
        if (event.target == modal) {
            cerrarModal();
        }
    }
</script>

<footer style="margin-top: 50px; padding: 40px 0; background: white; border-top: 1px solid #e2e8f0; text-align: center;">
    <p style="color: var(--text-muted); font-size: 14px;">
        &copy; <?= date('Y') ?> TheWebDealer - Todos los derechos reservados.
    </p>
</footer>

<script src="../assets/js/app.js"></script>
</body>
</html>
<?php
include "config/db.php";
include "includes/header.php";

if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$userData = $stmt->get_result()->fetch_assoc();

// Por esto (usando la variable que ya tienes de la sesión o la DB):
$foto_actual = !empty($userData['foto_perfil']) ? $userData['foto_perfil'] : 'assets\img\User.png';
?>

<main class="container profile-main">
    <div class="profile-card">
        
        <div class="profile-header">
            <h2 class="title-bold">Mi Perfil</h2>
            <button id="btnToggleEdit" class="btn-secondary">
                <i class="fas fa-edit"></i> Editar
            </button>
        </div>

        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success">Cambios guardados con éxito</div>
        <?php endif; ?>

        <form action="auth/update_profile.php" method="POST" enctype="multipart/form-data" id="profileForm">
            
            <div class="profile-avatar-wrapper">
                <div class="profile-img-container">
                    <img src="<?= $foto_actual ?>" id="imgPreview" class="profile-avatar">
                    <label for="fotoInput" class="camera-badge edit-mode" style="display: none;">
                        <i class="fas fa-camera"></i>
                    </label>
                </div>
                <input type="file" name="foto" id="fotoInput" style="display: none;" accept="image/*">
            </div>

            <div class="profile-grid">
                <div>
                    <label class="profile-label">Nombre</label>
                    <input type="text" name="nombre" class="input-profile" value="<?= htmlspecialchars($userData['nombre']) ?>" readonly required>
                </div>
                <div>
                    <label class="profile-label">Apellido</label>
                    <input type="text" name="apellido" class="input-profile" value="<?= htmlspecialchars($userData['apellido'] ?? '') ?>" readonly required>
                </div>
            </div>

            <div class="form-group">
                <label class="profile-label">Email</label>
                <input type="email" value="<?= htmlspecialchars($userData['email']) ?>" disabled class="input-profile text-muted">
            </div>

            <div class="form-group">
                <label class="profile-label">Teléfono</label>
                <input type="text" name="telefono" class="input-profile" value="<?= htmlspecialchars($userData['telefono'] ?? '') ?>" readonly>
            </div>

            <div class="form-group">
                <label class="profile-label">Dirección</label>
                <textarea name="direccion" class="input-profile" rows="2" readonly><?= htmlspecialchars($userData['direccion'] ?? '') ?></textarea>
            </div>

            <div class="edit-mode btn-group-edit" style="display: none;">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <button type="button" id="btnCancel" class="btn-secondary">Cancelar</button>
            </div>

            <div class="read-mode text-center">
                <a href="auth/logout.php" class="text-danger font-bold">Cerrar Sesión</a>
            </div>
        </form>
    </div>
</main>

<footer style="margin-top: 50px; padding: 40px 0; background: white; border-top: 1px solid #e2e8f0; text-align: center;">
    <p style="color: var(--text-muted); font-size: 14px;">
        &copy; <?= date('Y') ?> TheWebDealer - Todos los derechos reservados.
    </p>
</footer>

<script src="assets/js/app.js"></script>

<script>
// (Aquí dejas el mismo JS que ya tenías, que funciona perfecto)
const btnToggle = document.getElementById('btnToggleEdit');
const btnCancel = document.getElementById('btnCancel');
const form = document.getElementById('profileForm');
const inputs = form.querySelectorAll('.input-profile:not([disabled])');
const editElements = document.querySelectorAll('.edit-mode');
const readElements = document.querySelectorAll('.read-mode');

function toggleEditMode(isEditing) {
    inputs.forEach(input => input.readOnly = !isEditing);
    editElements.forEach(el => el.style.display = isEditing ? 'flex' : 'none');
    readElements.forEach(el => el.style.display = isEditing ? 'none' : 'block');
    btnToggle.style.display = isEditing ? 'none' : 'inline-block';
}

btnToggle.onclick = (e) => { e.preventDefault(); toggleEditMode(true); };
btnCancel.onclick = () => toggleEditMode(false);

document.getElementById('fotoInput').onchange = evt => {
    const [file] = document.getElementById('fotoInput').files;
    if (file) document.getElementById('imgPreview').src = URL.createObjectURL(file);
}
</script>
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Calculamos el total de items para el badge del carrito
$total_items = isset($_SESSION['carrito']) ? array_sum($_SESSION['carrito']) : 0;

if ($total_items < 0) {
    $total_items = 0;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TiendaPro</title>
    <link rel="stylesheet" href="/E-COMMERCE-EJEMPLO/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="/E-COMMERCE-EJEMPLO/index.php" class="logo">Tienda<span>Pro</span></a>
            
            <form action="/E-COMMERCE-EJEMPLO/index.php" method="GET" style="display: flex; flex: 1; max-width: 500px; margin: 0 30px; background: none; box-shadow: none; padding: 0;">
                <input type="text" name="buscar" placeholder="Buscar productos..." value="<?= isset($_GET['buscar']) ? htmlspecialchars($_GET['buscar']) : '' ?>" style="margin-bottom: 0; border-radius: 20px 0 0 20px; border: 1px solid #e2e8f0; padding: 10px 20px; width: 100%;">
                <button type="submit" style="background: var(--primary); color: white; border: none; padding: 0 20px; border-radius: 0 20px 20px 0; cursor: pointer;">
                    <i class="fas fa-search"></i>
                </button>
            </form>

            <div class="nav-links">
                <a href="/E-COMMERCE-EJEMPLO/index.php">Inicio</a>
                
                <a href="/E-COMMERCE-EJEMPLO/carrito.php" class="cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                    <?php if ($total_items > 0): ?>
                        <span class="badge"><?= $total_items ?></span>
                    <?php endif; ?>
                </a>

                <?php if (isset($_SESSION['user'])): ?>
                    <div class="user-dropdown">
                        <button class="dropbtn" style="display: flex; align-items: center; gap: 8px; background: none; border: none; cursor: pointer; padding: 0;">
                            <?php 
                            $user_photo = !empty($_SESSION['user']['foto']) ? $_SESSION['user']['foto'] : 'assets\img\User.png';
                            ?>
                            <div style="width: 35px; height: 35px; border-radius: 50%; overflow: hidden; border: 2px solid #e2e8f0; display: flex; align-items: center; justify-content: center;">
                                <img src="<?= $user_photo ?>" alt="Perfil" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <i class="fas fa-chevron-down" style="font-size: 10px; color: #475569;"></i>
                        </button>

                        <div class="dropdown-content">
                            <div class="user-header"><strong><?= htmlspecialchars($_SESSION['user']['nombre']) ?></strong></div>
                            <hr>
                            
                            <?php if(($_SESSION['user']['rol'] ?? '') === 'admin'): ?>
                                <a href="/E-COMMERCE-EJEMPLO/admin/index.php"><i class="fas fa-tools"></i> Admin</a>
                            <?php endif; ?>

                            <a href="/E-COMMERCE-EJEMPLO/perfil.php"><i class="fas fa-user-cog"></i> Perfil</a>
                            <a href="/E-COMMERCE-EJEMPLO/logout.php" style="color: #ef4444;"><i class="fas fa-sign-out-alt"></i> Salir</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="/E-COMMERCE-EJEMPLO/auth/login.php" class="btn" style="width: auto; padding: 8px 20px;">Ingresar</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
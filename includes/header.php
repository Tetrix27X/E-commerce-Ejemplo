<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Calculamos el total de items
$total_items = isset($_SESSION['carrito']) ? array_sum($_SESSION['carrito']) : 0;
if ($total_items < 0) $total_items = 0;

// Ruta base
$base_url = "/E-COMMERCE-EJEMPLO";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TiendaPro</title>
    <link rel="stylesheet" href="<?= $base_url ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .badge:empty, .badge[data-count="0"] { display: none; }
        .user-photo-container {
            width: 35px; height: 35px; border-radius: 50%; 
            overflow: hidden; border: 2px solid #e2e8f0; 
            display: flex; align-items: center; justify-content: center;
        }
        /* Asegura que el dropdown se vea sobre otros elementos */
        .dropdown-content { z-index: 1000; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="<?= $base_url ?>/index.php" class="logo">Tienda<span>Pro</span></a>
            
            <form action="<?= $base_url ?>/index.php" method="GET" style="display: flex; flex: 1; max-width: 500px; margin: 0 30px; background: none; box-shadow: none; padding: 0;">
                <input type="text" name="buscar" placeholder="Buscar productos..." 
                       value="<?= isset($_GET['buscar']) ? htmlspecialchars($_GET['buscar']) : '' ?>" 
                       style="margin-bottom: 0; border-radius: 20px 0 0 20px; border: 1px solid #e2e8f0; padding: 10px 20px; width: 100%;">
                <button type="submit" style="background: var(--primary); color: white; border: none; padding: 0 20px; border-radius: 0 20px 20px 0; cursor: pointer;">
                    <i class="fas fa-search"></i>
                </button>
            </form>

            <div class="nav-links">
                <a href="<?= $base_url ?>/index.php">Inicio</a>
                
                <a href="<?= $base_url ?>/carrito.php" class="cart-icon" style="position: relative;">
                    <i class="fas fa-shopping-cart"></i>
                    <span id="cart-count-badge" class="badge" data-count="<?= $total_items ?>" 
                          style="background: #ef4444; color: white; border-radius: 50%; padding: 2px 6px; font-size: 11px; position: absolute; top: -5px; right: -10px; font-weight: 800; min-width: 18px; text-align: center; border: 2px solid white;">
                        <?= $total_items > 0 ? $total_items : '' ?>
                    </span>
                </a>

                <?php if (isset($_SESSION['user'])): ?>
                    <div class="user-dropdown">
                        <button class="dropbtn" style="display: flex; align-items: center; gap: 8px; background: none; border: none; cursor: pointer; padding: 0;">
                            <?php 
                                $user_photo = !empty($_SESSION['user']['foto']) ? $_SESSION['user']['foto'] : $base_url . '/assets/img/User.png';
                            ?>
                            <div class="user-photo-container">
                                <img src="<?= $user_photo ?>" alt="Perfil" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <i class="fas fa-chevron-down" style="font-size: 10px; color: #475569;"></i>
                        </button>

                        <div class="dropdown-content">
                            <div class="user-header"><strong><?= htmlspecialchars($_SESSION['user']['nombre']) ?></strong></div>
                            <hr>
                            
                            <a href="<?= $base_url ?>/perfil.php"><i class="fas fa-user-circle"></i> Perfil</a>
                            
                            <a href="<?= $base_url ?>/mis_pedidos.php"><i class="fas fa-shopping-bag"></i> Mis Compras</a>
                            
                            <a href="<?= $base_url ?>/soporte.php"><i class="fas fa-headset"></i> Soporte Técnico</a>
                            
                            <?php if(($_SESSION['user']['rol'] ?? '') === 'admin'): ?>
                                <a href="<?= $base_url ?>/admin/index.php"><i class="fas fa-tools"></i> Admin</a>
                            <?php endif; ?>
                            
                            <hr>
                            <a href="<?= $base_url ?>/logout.php" style="color: #ef4444;"><i class="fas fa-sign-out-alt"></i> Salir</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?= $base_url ?>/auth/login.php" class="btn" style="width: auto; padding: 8px 20px;">Ingresar</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
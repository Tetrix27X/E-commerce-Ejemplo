<?php
session_start();
include "config/db.php";

// LÓGICA PARA AGREGAR PRODUCTOS (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $accion = $_POST['accion'];

    // --- BLOQUE DE SEGURIDAD ---
    if (!isset($_SESSION['user'])) {
        header("Location: auth/login.php?msg=debes_loguearte");
        exit;
    }
    // ---------------------------

    if ($accion === 'agregar' || $accion === 'comprar_ahora') {
        // 1. Consultamos el stock real
        $stmt = $conn->prepare("SELECT stock FROM productos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $producto = $res->fetch_assoc();

        if ($producto) {
            $stock_disponible = $producto['stock'];
            $cantidad_en_carrito = isset($_SESSION['carrito'][$id]) ? $_SESSION['carrito'][$id] : 0;

            if ($stock_disponible > $cantidad_en_carrito) {
                // 2. ACTUALIZAR SESIÓN
                if (!isset($_SESSION['carrito'])) {
                    $_SESSION['carrito'] = [];
                }
                
                if (isset($_SESSION['carrito'][$id])) {
                    $_SESSION['carrito'][$id]++;
                } else {
                    $_SESSION['carrito'][$id] = 1;
                }

                // 3. ACTUALIZAR BASE DE DATOS (PERSISTENCIA)
                $user_id = $_SESSION['user']['id'];
                $nueva_cantidad = $_SESSION['carrito'][$id];

                $check = $conn->prepare("SELECT id FROM carrito WHERE usuario_id = ? AND producto_id = ?");
                $check->bind_param("ii", $user_id, $id);
                $check->execute();
                
                if ($check->get_result()->num_rows > 0) {
                    $upd = $conn->prepare("UPDATE carrito SET cantidad = ? WHERE usuario_id = ? AND producto_id = ?");
                    $upd->bind_param("iii", $nueva_cantidad, $user_id, $id);
                    $upd->execute();
                } else {
                    $ins = $conn->prepare("INSERT INTO carrito (usuario_id, producto_id, cantidad) VALUES (?, ?, ?)");
                    $ins->bind_param("iii", $user_id, $id, $nueva_cantidad);
                    $ins->execute();
                }

                // 4. REDIRECCIÓN INTELIGENTE
                if ($accion === 'comprar_ahora') {
                    header("Location: checkout.php");
                } else {
                    header("Location: " . $_SERVER['HTTP_REFERER']);
                }
                exit;

            } else {
                // Si no hay stock suficiente
                header("Location: " . $_SERVER['HTTP_REFERER'] . "?error=sin_stock");
                exit;
            }
        }
    }
}

// LÓGICA PARA VACIAR EL CARRITO (GET)
if (isset($_GET['limpiar'])) {
    if (isset($_SESSION['user'])) {
        $user_id = $_SESSION['user']['id'];
        $del = $conn->prepare("DELETE FROM carrito WHERE usuario_id = ?");
        $del->bind_param("i", $user_id);
        $del->execute();
    }
    
    unset($_SESSION['carrito']);
    header("Location: carrito.php");
    exit;
}
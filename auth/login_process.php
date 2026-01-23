<?php
session_start();
include "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    // Buscamos al usuario por email
    $stmt = $conn->prepare("SELECT id, nombre, password FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($user = $resultado->fetch_assoc()) {
        // Verificamos si la contraseña es correcta
        if (password_verify($pass, $user['password'])) {
            // 1. Creamos la sesión del usuario
            $_SESSION['user'] = [
                'id' => $user['id'],
                'nombre' => $user['nombre']
            ];

            // 2. CARGAR CARRITO DESDE LA BASE DE DATOS (Persistencia)
            // Esto recupera los productos que guardamos en la tabla 'carrito'
            $stmt_cart = $conn->prepare("SELECT producto_id, cantidad FROM carrito WHERE usuario_id = ?");
            $stmt_cart->bind_param("i", $user['id']);
            $stmt_cart->execute();
            $res_cart = $stmt_cart->get_result();

            $_SESSION['carrito'] = []; // Limpiamos la mochila temporal para meter lo de la DB
            while ($item = $res_cart->fetch_assoc()) {
                $_SESSION['carrito'][$item['producto_id']] = $item['cantidad'];
            }

            // 3. Todo listo, vamos al index
            header("Location: ../index.php");
            exit;
        }
    }
    
    // Si la contraseña no coincide o el email no existe
    header("Location: login.php?error=1");
    exit;
}
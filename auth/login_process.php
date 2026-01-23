<?php
session_start();
include "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    // 1. AGREGAMOS 'rol' A LA CONSULTA SQL
    $stmt = $conn->prepare("SELECT id, nombre, password, rol FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($user = $resultado->fetch_assoc()) {
        if (password_verify($pass, $user['password'])) {
            
            // 2. AGREGAMOS EL 'rol' A LA SESIÓN
            $_SESSION['user'] = [
                'id' => $user['id'],
                'nombre' => $user['nombre'],
                'rol' => $user['rol'] // <--- Ahora sí, PHP sabe quién eres
            ];

            // 3. CARGAR CARRITO (Esto lo dejamos igual)
            $stmt_cart = $conn->prepare("SELECT producto_id, cantidad FROM carrito WHERE usuario_id = ?");
            $stmt_cart->bind_param("i", $user['id']);
            $stmt_cart->execute();
            $res_cart = $stmt_cart->get_result();

            $_SESSION['carrito'] = []; 
            while ($item = $res_cart->fetch_assoc()) {
                $_SESSION['carrito'][$item['producto_id']] = $item['cantidad'];
            }

            header("Location: ../index.php");
            exit;
        }
    }
    
    header("Location: login.php?error=1");
    exit;
}
<?php
session_start();
include "../config/db.php"; // Subimos un nivel para llegar a config/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Limpieza de datos recibidos
    $nombre    = trim($_POST['nombre']);
    $apellido  = trim($_POST['apellido']);
    $email     = trim($_POST['email']);
    $telefono  = trim($_POST['telefono']);
    $direccion = trim($_POST['direccion']);
    $pass      = $_POST['password'];

    // 2. Verificar si el email ya existe
    $checkEmail = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
    $checkEmail->bind_param("s", $email);
    $checkEmail->execute();
    $res = $checkEmail->get_result();

    if ($res->num_rows > 0) {
        // Si existe, vuelve al formulario con el error
        header("Location: register.php?error=email_existe");
        exit;
    }

    // 3. Encriptar contraseña de forma segura
    $password_encriptada = password_hash($pass, PASSWORD_DEFAULT);

    // 4. Insertar nuevo usuario (Punto 1 completo)
    // El orden de las 's' en bind_param debe ser igual al orden de las columnas
    $stmt = $conn->prepare("INSERT INTO usuarios (nombre, apellido, email, telefono, direccion, password) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $nombre, $apellido, $email, $telefono, $direccion, $password_encriptada);

    if ($stmt->execute()) {
        $nuevo_id = $stmt->insert_id;

        // 5. Sesión automática para no pedir login de nuevo
        $_SESSION['user'] = [
            'id'       => $nuevo_id,
            'nombre'   => $nombre,
            'apellido' => $apellido,
            'email'    => $email
        ];

        // Redirigir al inicio (fuera de la carpeta auth)
        header("Location: ../index.php?success=registro_exitoso");
        exit;
    } else {
        // Error de base de datos
        header("Location: register.php?error=db");
        exit;
    }
} else {
    // Si entran por URL sin POST, mandarlos al registro
    header("Location: register.php");
    exit;
}
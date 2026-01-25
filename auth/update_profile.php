<?php
session_start();
include "../config/db.php";

require_once __DIR__ . '/../vendor/autoload.php';

use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;

Configuration::instance([
    'cloud' => [
        'cloud_name' => 'dh5hw8gse', 
        'api_key'    => '629194999766873', 
        'api_secret' => '9A7vXzjxYrcC2c0tfQsZBsxChiw'
    ],
    'url' => ['secure' => true]
]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id   = $_SESSION['user']['id'];
    $nombre    = trim($_POST['nombre']);
    $apellido  = trim($_POST['apellido']);
    $telefono  = trim($_POST['telefono']);
    $direccion = trim($_POST['direccion']);
    $foto_url  = null;

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        try {
            $upload = new UploadApi();
            $resultado = $upload->upload($_FILES['foto']['tmp_name'], [
                "folder" => "usuarios_tienda",
                "public_id" => "user_" . $user_id,
                "overwrite" => true
            ]);
            $foto_url = $resultado['secure_url'];
            
            // --- EL TRUCO PARA EL HEADER ---
            // Actualizamos la sesión con la nueva URL de Cloudinary inmediatamente
            $_SESSION['user']['foto'] = $foto_url; 

        } catch (Exception $e) {
            header("Location: ../perfil.php?error=upload");
            exit;
        }
    }

    // Actualizar Base de Datos
    if ($foto_url) {
        // Asegúrate de que la columna se llame foto_perfil en tu DB
        $stmt = $conn->prepare("UPDATE usuarios SET nombre=?, apellido=?, telefono=?, direccion=?, foto_perfil=? WHERE id=?");
        $stmt->bind_param("sssssi", $nombre, $apellido, $telefono, $direccion, $foto_url, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE usuarios SET nombre=?, apellido=?, telefono=?, direccion=? WHERE id=?");
        $stmt->bind_param("ssssi", $nombre, $apellido, $telefono, $direccion, $user_id);
    }

    if ($stmt->execute()) {
        // También actualizamos el nombre en la sesión por si el usuario lo cambió
        $_SESSION['user']['nombre'] = $nombre;
        header("Location: ../perfil.php?success=1");
    } else {
        header("Location: ../perfil.php?error=db");
    }
}
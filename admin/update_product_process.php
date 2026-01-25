<?php
session_start();
include "../config/db.php";
require '../vendor/autoload.php'; // Cargamos Cloudinary vía Composer

use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;

// --- CONFIGURACIÓN CLOUDINARY ---
// Recordá poner tus credenciales reales aquí
Configuration::instance([
    'cloud' => [
        'cloud_name' => 'dh5hw8gse', 
        'api_key'    => '629194999766873', 
        'api_secret' => '9A7vXzjxYrcC2c0tfQsZBsxChiw'
    ],
    'url' => ['secure' => true]
]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Tomamos los datos del formulario
    $id           = intval($_POST['id']);
    $nombre       = trim($_POST['nombre']);
    $precio       = $_POST['precio'];
    $descuento    = $_POST['descuento'];
    $stock         = $_POST['stock'];
    $descripcion  = trim($_POST['descripcion']);
    $envio_gratis = isset($_POST['envio_gratis']) ? 1 : 0;

    // 1. Buscamos la imagen actual en la BD por si el usuario NO sube una nueva
    $stmt_img = $conn->prepare("SELECT imagen FROM productos WHERE id = ?");
    $stmt_img->bind_param("i", $id);
    $stmt_img->execute();
    $res = $stmt_img->get_result()->fetch_assoc();
    $url_imagen = $res['imagen'];

    // 2. ¿Subió una imagen nueva? Si es así, la mandamos a Cloudinary
    if (isset($_FILES['nueva_imagen']) && $_FILES['nueva_imagen']['error'] === UPLOAD_ERR_OK) {
        try {
            $upload = new UploadApi();
            $response = $upload->upload($_FILES['nueva_imagen']['tmp_name'], [
                'folder' => 'productos_tienda' // Se guarda en esta carpeta en tu Cloudinary
            ]);
            $url_imagen = $response['secure_url']; // Reemplazamos la URL vieja con la nueva
        } catch (Exception $e) {
            die("Error al subir la nueva imagen a Cloudinary: " . $e->getMessage());
        }
    }

    // 3. Ejecutamos el UPDATE final (incluyendo la variable $url_imagen)
    $stmt = $conn->prepare("UPDATE productos SET nombre=?, precio=?, descuento=?, stock=?, descripcion=?, envio_gratis=?, imagen=? WHERE id=?");
    
    // "sdiisisi" -> string, double, int, int, string, int, string, int
    $stmt->bind_param("sdiisisi", $nombre, $precio, $descuento, $stock, $descripcion, $envio_gratis, $url_imagen, $id);

    if ($stmt->execute()) {
        // Redirigimos con éxito
        header("Location: productos.php?success=edit");
        exit;
    } else {
        echo "Error al actualizar la base de datos: " . $conn->error;
    }
} else {
    // Si alguien intenta entrar al archivo por URL sin POST
    header("Location: productos.php");
    exit;
}
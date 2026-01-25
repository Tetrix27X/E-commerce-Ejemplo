<?php
session_start();
include "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_SESSION['user']['rol'] === 'admin') {
    $id = intval($_POST['pedido_id']);
    $estado = $_POST['nuevo_estado'];

    $stmt = $conn->prepare("UPDATE pedidos SET estado = ? WHERE id = ?");
    $stmt->bind_param("si", $estado, $id);
    
    if ($stmt->execute()) {
        header("Location: pedidos.php?msg=estado_actualizado");
    } else {
        echo "Error al actualizar";
    }
}
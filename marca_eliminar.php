<?php
include_once 'conexion.php';

if (!isset($_GET['id'])) {
    header("Location: marcas.php");
    exit;
}

$id = $_GET['id'];

$sql = "DELETE FROM tblmarcas WHERE intid_Marca = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: marcas.php");
    exit;
} else {
    echo "Error al eliminar: " . $conn->error;
}

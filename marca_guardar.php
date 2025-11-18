<?php
include_once 'conexion.php';

$nombre = $_POST['vchNombre'];

$sql = "INSERT INTO tblmarcas (vchNombre) VALUES (?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $nombre);

if ($stmt->execute()) {
    header("Location: marcas.php");
    exit;
} else {
    echo "Error al guardar la marca: " . $conn->error;
}
?>

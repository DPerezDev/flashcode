<?php
include_once 'conexion.php';

$nombre = $_POST['vchNombre'];

$sql = "INSERT INTO tblcategoria (vchNombre) VALUES (?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $nombre);

if ($stmt->execute()) {
    header("Location: categorias.php");
    exit;
} else {
    echo "Error al guardar la categoría: " . $conn->error;
}
?>

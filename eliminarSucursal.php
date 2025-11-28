<?php
include("conexion.php");

if (!isset($_GET['id'])) {
    die("ID no especificado");
}

$id = intval($_GET['id']);

$sql = "DELETE FROM tblsucursales WHERE intid = $id";

if ($conn->query($sql)) {
    header("Location: listaSucursales.php?eliminado=1");
    exit;
} else {
    echo "Error al eliminar: " . $conn->error;
}
?>

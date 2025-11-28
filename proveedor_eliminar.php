<?php
include_once 'conexion.php';
if (!isset($_GET['id'])) {
    header("Location: proveedores.php");
    exit;
}
$id = $_GET['id'];
$sql = "DELETE FROM tblproveedor WHERE vchRFC = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id);
$stmt->execute();
header("Location: proveedores.php?eliminado=1");
exit;
?>

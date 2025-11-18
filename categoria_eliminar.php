<?php
include_once 'conexion.php';

if (!isset($_GET['id'])) {
    header("Location: categorias.php");
    exit;
}

$id = $_GET['id'];
$sql = "DELETE FROM tblcategoria WHERE intid_Categoria = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: categorias.php");
exit;
?>

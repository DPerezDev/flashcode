<?php
include_once 'conexion.php';

if (!isset($_GET['id']) || !isset($_GET['estado'])) {
    die("Datos incompletos.");
}

$id = intval($_GET['id']);
$estado = intval($_GET['estado']); // 0 = inactivo, 1 = activo

$sql = "UPDATE tblpreguntasfrecuentes SET estado = ?, fecha = NOW() WHERE intid = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $estado, $id);

if ($stmt->execute()) {
    header("Location: preguntasFrecuentes.php");
    exit;
} else {
    echo "Error: " . $conn->error;
}
?>
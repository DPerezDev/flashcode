<?php
include("conexion.php");

if (isset($_GET['id']) && isset($_GET['Estado'])) 
{
    $id = $_GET['id'];
    $estado = $_GET['Estado'];

   
    $sql = "UPDATE tblinformacion SET Estado = ? WHERE intid = ?";
    $stmt = $conn->prepare($sql);  
    $stmt->bind_param("ii", $estado, $id);

    if ($stmt->execute()) {
        header("Location: informacionEmpresa.php");
        exit;
    } 
} 
?>

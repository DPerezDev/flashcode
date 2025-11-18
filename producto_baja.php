<?php
include("conexion.php");

if (isset($_GET['id']) && isset($_GET['estado'])) 
{
    $id = $_GET['id'];
    $estado = $_GET['estado'];

   
    $sql = "UPDATE tblproductos SET Estado = ? WHERE vchNo_Serie = ?";
    $stmt = $conn->prepare($sql);  
    $stmt->bind_param("is", $estado, $id);

    if ($stmt->execute()) {
        header("Location: menuAdministrador.php");
        exit;
    } 
} 
?>

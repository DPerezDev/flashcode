<?php
include_once 'conexion.php';

// Verificar que se recibió el id
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Preparar la consulta de eliminación
    $sql = "DELETE FROM tblcontacto_info WHERE intid = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Error en prepare: " . $conn->error);
    }

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Redirigir a la lista de contactos después de eliminar
        header("Location: contactoLista.php");
        exit();
    } else {
        die("Error al eliminar el contacto: " . $stmt->error);
    }

} else {
    // Si no se recibe id, redirigir
    header("Location: contactoLista.php");
    exit();
}
?>

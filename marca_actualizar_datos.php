    <?php
include_once 'conexion.php';

$id = $_POST['intid_Marca'];
$nombre = $_POST['vchNombre'];

$sql = "UPDATE tblmarcas SET vchNombre=? WHERE intid_Marca=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $nombre, $id);

if ($stmt->execute()) {
    header("Location: marcas.php");
    exit;
} else {
    echo "Error al actualizar: " . $conn->error;
}

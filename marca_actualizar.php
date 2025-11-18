<?php
include_once 'conexion.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['intid_Marca'];
    $nombre = $_POST['vchNombre'];

    
    $sql = "UPDATE tblmarcas SET vchNombre = ? WHERE intid_Marca = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $nombre, $id);

    if ($stmt->execute()) {
        header("Location: marcas.php?actualizado=1");
        exit;
    } else {
        echo "Error al actualizar la marca.";
        exit;
    }
}


if (!isset($_GET['id'])) {
    header("Location: marcas.php");
    exit;
}

$id = $_GET['id'];


$sql = "SELECT * FROM tblmarcas WHERE intid_Marca = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$marca = $result->fetch_assoc();

if (!$marca) {
    echo "Marca no encontrada.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Actualizar Marca</title>
  <link rel="stylesheet" href="estiloAdmin.css">
  
</head>
<body class= "sucursalesBody">
  <form class="formulario-sucursal" action="marca_actualizar.php" method="POST">
    <h2>Actualizar marca</h2>

    <input type="hidden" name="intid_Marca" value="<?php echo htmlspecialchars($marca['intid_Marca']); ?>">

    <label for="vchNombre">Nombre de marca:</label>
    <input type="text" id="vchNombre" name="vchNombre" value="<?php echo htmlspecialchars($marca['vchNombre']); ?>" required>

    <div class="botones">
      <button type="submit" class="guardar">Actualizar</button>
      <button type="button" onclick="window.location.href='marcas.php'" class="cancelar">Cancelar</button>
    </div>
  </form>
</body>
</html>

<?php
include_once 'conexion.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['intid_Categoria'];
    $nombre = $_POST['vchNombre'];

    $sql = "UPDATE tblcategoria SET vchNombre = ? WHERE intid_Categoria = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $nombre, $id);

    if ($stmt->execute()) {
        header("Location: categorias.php?actualizado=1");
        exit;
    } else {
        echo "Error al actualizar la categoría.";
        exit;
    }
}


if (!isset($_GET['id'])) {
    header("Location: categorias.php");
    exit;
}

$id = $_GET['id'];


$sql = "SELECT * FROM tblcategoria WHERE intid_Categoria = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$categoria = $result->fetch_assoc();

if (!$categoria) {
    echo "Categoría no encontrada.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Actualizar Categoría</title>
  <link rel="stylesheet" href="estiloAdmin.css">

</head>
<body class="sucursalesBody">

  <form class="formulario-sucursal" action="categoria_actualizar.php" method="POST">
    <h2>Actualizar Categoría</h2>

    <input type="hidden" name="intid_Categoria" value="<?php echo $categoria['intid_Categoria']; ?>">

    <label for="vchNombre_Categoria">Nombre de categoría:</label>
    <input type="text" id="vchNombre" name="vchNombre" value="<?php echo $categoria['vchNombre']; ?>" required>

    <div class="botones">
      <button type="submit" class="guardar" >Actualizar</button>
      <button type="button" class="cancelar" onclick="window.location.href='categorias.php'">Cancelar</button>
    </div>
  </form>
</body>
</html>

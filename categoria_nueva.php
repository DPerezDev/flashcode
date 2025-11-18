<?php
include_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') 
{
    $nombre = $_POST['vchNombre'];

    $sql = "INSERT INTO tblcategoria (vchNombre) VALUES (?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $nombre);

    if ($stmt->execute()) {
        header("Location: categorias.php?agregado=1");
        exit;
    } else {
        echo "Error al agregar la categoría.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Nueva Categoría</title>
  <link rel="stylesheet" href="estiloAdmin.css">

</head>
<body class="sucursalesBody">
  <form class="formulario-sucursal" action="categoria_nueva.php" method="POST">
    <h2>Nueva Categoría</h2>

    <label for="vchNombre">Nombre de categoría:</label>
    <input type="text" id="vchNombre" name="vchNombre" required>

    <div class="botones">
      <button type="submit" class="guardar">Guardar</button>
      <button type="button" class="cancelar" onclick="window.location.href='categorias.php'" >Cancelar</button>
    </div>
  </form>
</body>
</html>

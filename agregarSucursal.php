<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    $nombre = $_POST['nombre'];
    $direccion = $_POST['direccion'];
    $ciudad = $_POST['ciudad'];
    $telefono = $_POST['telefono'];
    $horario = $_POST['horario'];
    $linkmapa = $_POST['linkmapa'];

    $sql = "INSERT INTO tblsucursales (vchnombre, vchdireccion, vchciudad, vchtelefono, vchhorario, vchlink_mapa)
            VALUES ('$nombre','$direccion','$ciudad','$telefono','$horario','$linkmapa')";

    if ($conn->query($sql) === TRUE) {
        header("Location: listaSucursales.php?agregado=1");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Nueva Sucursal</title>
<link rel="stylesheet" href="estiloAdmin.css">
</head>

<body class="sucursalesBody">

<form class="formulario-sucursal" action="agregarSucursal.php" method="POST">

    <h2>Nueva Sucursal</h2>

    <label>Nombre de la sucursal:</label>
    <input type="text" name="nombre" required>

    <label>Dirección:</label>
    <input type="text" name="direccion" required>

    <label>Ciudad:</label>
    <input type="text" name="ciudad" required>

    <label>Teléfono:</label>
    <input type="text" name="telefono">

    <label>Horario:</label>
    <input type="text" name="horario" placeholder="9am - 6pm">

    <label>Link de Google Maps:</label>
    <input type="text" name="linkmapa" placeholder="https://maps.google.com/...">

    <div class="botones">
      <button type="submit" class="guardar">Guardar</button>
      <button type="button" class="cancelar" onclick="window.location. href='listaSucursales.php'">
        Cancelar
      </button>
    </div>

</form>

</body>

</body>
</html>

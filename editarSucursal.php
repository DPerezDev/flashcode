<?php
include("conexion.php");

if (!isset($_GET['id'])) {
    die("ID no especificado");
}

$id = intval($_GET['id']);

$sql = "SELECT * FROM tblsucursales WHERE intid = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Sucursal no encontrada");
}

$sucursal = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    $nombre = $_POST['nombre'];
    $direccion = $_POST['direccion'];
    $ciudad = $_POST['ciudad'];
    $telefono = $_POST['telefono'];
    $horario = $_POST['horario'];
    $linkmapa = $_POST['linkmapa'];

    $update = "UPDATE tblsucursales SET 
                vchnombre='$nombre',
                vchdireccion='$direccion',
                vchciudad='$ciudad',
                vchtelefono='$telefono',
                vchhorario='$horario',
                vchlink_mapa='$linkmapa'
                WHERE intid=$id";

    if ($conn->query($update)) {
        header("Location: listaSucursales.php?editado=1");
        exit;
    } else {
        echo "Error al guardar: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Sucursal</title>
    <link rel="stylesheet" href="estiloAdmin.css">
</head>

<body class="sucursalesBody">

<form class="formulario-sucursal" action="" method="POST">

    <h2>Editar Sucursal</h2>

    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?= $sucursal['vchnombre'] ?>" required>

    <label>Dirección:</label>
    <input type="text" name="direccion" value="<?= $sucursal['vchdireccion'] ?>" required>

    <label>Ciudad:</label>
    <input type="text" name="ciudad" value="<?= $sucursal['vchciudad'] ?>" required>

    <label>Teléfono:</label>
    <input type="text" name="telefono" value="<?= $sucursal['vchtelefono'] ?>">

    <label>Horario:</label>
    <input type="text" name="horario" value="<?= $sucursal['vchhorario'] ?>">

    <label>Link de Google Maps:</label>
    <input type="text" name="linkmapa" value="<?= $sucursal['vchlink_mapa'] ?>">

    <div class="botones">
        <button type="submit" class="guardar">Guardar cambios</button>

        <button type="button" class="cancelar"
            onclick="window.location.href='listaSucursales.php'">
            Cancelar
        </button>
    </div>

</form>

</body>
</html>

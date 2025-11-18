<?php
include_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "UPDATE tblproveedor SET 
    vchNombre=?, vchApellido_Paterno=?, vchApellido_Materno=?, vchColonia=?, intNo_ExteriorInterior=?, 
    vchCodigo_Postal=?, vchCalle=?, vchTelefono=?, vchCorreo=?, vchRazon_Social=? 
    WHERE vchRFC=?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssiisssss",
        $_POST['vchNombre'], $_POST['vchApellido_Paterno'], $_POST['vchApellido_Materno'],
        $_POST['vchColonia'], $_POST['intNo_ExteriorInterior'], $_POST['vchCodigo_Postal'],
        $_POST['vchCalle'], $_POST['vchTelefono'], $_POST['vchCorreo'], $_POST['vchRazon_Social'],
        $_POST['vchRFC']
    );

    if ($stmt->execute()) {
        header("Location: proveedores.php?actualizado=1");
        exit;
    } else {
        echo "Error al actualizar el proveedor: " . $conn->error;
    }
}

if (!isset($_GET['id'])) { header("Location: proveedores.php"); exit; }
$id = $_GET['id'];

$sql = "SELECT * FROM tblproveedor WHERE vchRFC=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id);
$stmt->execute();
$proveedor = $stmt->get_result()->fetch_assoc();

if (!$proveedor) { echo "Proveedor no encontrado."; exit; }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Proveedor</title>
  <link rel="stylesheet" href="estiloAdmin.css">
</head>
<body class="sucursalesBody">
  <form class="formulario-sucursal" action="proveedor_actualizar.php" method="POST">
    <h2>Actualizar proveedor</h2>

    <input type="hidden" name="vchRFC" value="<?= htmlspecialchars($proveedor['vchRFC']) ?>">

    <label for="vchNombre">Nombre:</label>
    <input type="text" id="vchNombre" name="vchNombre" value="<?= htmlspecialchars($proveedor['vchNombre']) ?>" required>

    <label for="vchApellido_Paterno">Apellido Paterno:</label>
    <input type="text" id="vchApellido_Paterno" name="vchApellido_Paterno" value="<?= htmlspecialchars($proveedor['vchApellido_Paterno']) ?>">

    <label for="vchApellido_Materno">Apellido Materno:</label>
    <input type="text" id="vchApellido_Materno" name="vchApellido_Materno" value="<?= htmlspecialchars($proveedor['vchApellido_Materno']) ?>">

    <label for="vchColonia">Colonia:</label>
    <input type="text" id="vchColonia" name="vchColonia" value="<?= htmlspecialchars($proveedor['vchColonia']) ?>">

    <label for="intNo_ExteriorInterior">No. Exterior / Interior:</label>
    <input type="number" id="intNo_ExteriorInterior" name="intNo_ExteriorInterior" value="<?= htmlspecialchars($proveedor['intNo_ExteriorInterior']) ?>">

    <label for="vchCodigo_Postal">Código Postal:</label>
    <input type="text" id="vchCodigo_Postal" name="vchCodigo_Postal" value="<?= htmlspecialchars($proveedor['vchCodigo_Postal']) ?>">

    <label for="vchCalle">Calle:</label>
    <input type="text" id="vchCalle" name="vchCalle" value="<?= htmlspecialchars($proveedor['vchCalle']) ?>">

    <label for="vchTelefono">Teléfono:</label>
    <input type="text" id="vchTelefono" name="vchTelefono" value="<?= htmlspecialchars($proveedor['vchTelefono']) ?>">

    <label for="vchCorreo">Correo:</label>
    <input type="email" id="vchCorreo" name="vchCorreo" value="<?= htmlspecialchars($proveedor['vchCorreo']) ?>">

    <label for="vchRazon_Social">Razón Social:</label>
    <input type="text" id="vchRazon_Social" name="vchRazon_Social" value="<?= htmlspecialchars($proveedor['vchRazon_Social']) ?>">

    <div class="botones">
      <button type="submit"class="guardar">Actualizar</button>
      <button type="button" onclick="window.location.href='proveedores.php'" class="cancelar">Cancelar</button>
    </div>
  </form>
</body>
</html>

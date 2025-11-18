<?php
include_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "INSERT INTO tblproveedor 
    (vchRFC, vchNombre, vchApellido_Paterno, vchApellido_Materno, vchColonia, intNo_ExteriorInterior, vchCodigo_Postal, vchCalle, vchTelefono, vchCorreo, vchRazon_Social)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssisssss",
        $_POST['vchRFC'], $_POST['vchNombre'], $_POST['vchApellido_Paterno'], $_POST['vchApellido_Materno'],
        $_POST['vchColonia'], $_POST['intNo_ExteriorInterior'], $_POST['vchCodigo_Postal'], $_POST['vchCalle'],
        $_POST['vchTelefono'], $_POST['vchCorreo'], $_POST['vchRazon_Social']
    );

    if ($stmt->execute()) {
        header("Location: proveedores.php?agregado=1");
        exit;
    } else {
        echo "Error al agregar proveedor: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Nuevo Proveedor</title>
  <link rel="stylesheet" href="estiloAdmin.css">
   
</head>
<body class="sucursalesBody">
  <form class="formulario-sucursal" action="proveedor_nuevo.php" method="POST">
    <h2>Registrar nuevo proveedor</h2>

    <label for="vchRFC">RFC:</label>
    <input type="text" id="vchRFC" name="vchRFC" required>

    <label for="vchNombre">Nombre:</label>
    <input type="text" id="vchNombre" name="vchNombre" required>

    <label for="vchApellido_Paterno">Apellido Paterno:</label>
    <input type="text" id="vchApellido_Paterno" name="vchApellido_Paterno">

    <label for="vchApellido_Materno">Apellido Materno:</label>
    <input type="text" id="vchApellido_Materno" name="vchApellido_Materno">

    <label for="vchColonia">Colonia:</label>
    <input type="text" id="vchColonia" name="vchColonia">

    <label for="intNo_ExteriorInterior">No. Exterior / Interior:</label>
    <input type="number" id="intNo_ExteriorInterior" name="intNo_ExteriorInterior">

    <label for="vchCodigo_Postal">Código Postal:</label>
    <input type="text" id="vchCodigo_Postal" name="vchCodigo_Postal">

    <label for="vchCalle">Calle:</label>
    <input type="text" id="vchCalle" name="vchCalle">

    <label for="vchTelefono">Teléfono:</label>
    <input type="text" id="vchTelefono" name="vchTelefono">

    <label for="vchCorreo">Correo:</label>
    <input type="email" id="vchCorreo" name="vchCorreo">

    <label for="vchRazon_Social">Razón Social:</label>
    <input type="text" id="vchRazon_Social" name="vchRazon_Social">

    <div class="botones">
      <button type="submit" class="guardar">Guardar</button>
      <button type="button" onclick="window.location.href='proveedores.php'" class="cancelar">Cancelar</button>
    </div>
  </form>
</body>
</html>

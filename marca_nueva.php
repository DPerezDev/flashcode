<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Nueva Marca</title>
  <link rel="stylesheet" href="estiloAdmin.css">
 
</head>
<body class="sucursalesBody">
  <form class="formulario-sucursal" action="marca_guardar.php" method="POST">
    <h2 >Registrar nueva marca</h2>

    <label for="vchNombre">Nombre de marca:</label>
    <input type="text" id="vchNombre" name="vchNombre" required>

    <div class="botones">
      <button type="submit" class="guardar">Guardar</button>
      <button type="button" class="cancelar" onclick="window.location.href='marcas.php'">Cancelar</button>
    </div>
  </form>
</body>
</html>

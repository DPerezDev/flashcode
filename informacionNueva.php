<?php
include_once 'conexion.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    
    if (empty($_POST['vchtitulo']) || empty($_POST['vchcontenido'])) {
        echo "<script>alert('Por favor completa los campos obligatorios.');</script>";

    } else {
       
       
        $sql = "INSERT INTO tblinformacion 
        (vchtitulo, vchcontenido)
        VALUES (?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss",
            $_POST['vchtitulo'],
            $_POST['vchcontenido'],
   
        );
        
        if ($stmt->execute()) {
           echo "<script>alert('Información agregada correctamente'); window.location='informacionEmpresa.php';</script>";
            exit;
        } else {
            echo "Error al agregar información: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Nueva Información</title>
  <link rel="stylesheet" href="estiloAdmin.css">
 
</head>
<body class="sucursalesBody">
  <form class="formulario-sucursal" action="informacionNueva.php" method="POST">
    <h2 >Registrar nueva informción</h2>

    <label for="vchtitulo">Titulo (Misión o Visión)</label>
    <input type="text" id="vchtitulo" name="vchtitulo" required>

    <label for="vchcontenido">Contenido:</label>
    <textarea id="vchcontenido" name="vchcontenido" rows="3"></textarea>


    <div class="botones">
      <button type="submit" class="guardar">Guardar</button>
      <button type="button" class="cancelar" onclick="window.location.href='informacionEmpresa.php'">Cancelar</button>
    </div>
  </form>
</body>
</html>

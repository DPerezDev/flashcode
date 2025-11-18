<?php
include_once 'conexion.php';

if (!isset($_GET['id'])) {
    header("Location: informacionEmpresa.php");
    exit;
}

$id = $_GET['id'];

$sql = "SELECT * FROM tblinformacion WHERE intid = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    echo "<script>alert('Información no encontrada'); window.location='informacionEmpresa.php';</script>";
    exit;
}

$informa = $resultado->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty($_POST['vchtitulo']) || empty($_POST['vchcontenido'])) {
        echo "<script>alert('Por favor completa los campos obligatorios.');</script>";
    } else {
        $sql = "UPDATE tblinformacion 
                SET vchtitulo = ?, vchcontenido = ?
                WHERE intid = ?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi",
            $_POST['vchtitulo'],
            $_POST['vchcontenido'],
            $id
        );
        
        if ($stmt->execute()) {
            echo "<script>alert('Información actualizada correctamente'); window.location='informacionEmpresa.php';</script>";
            exit;
        } else {
            echo "Error al actualizar información: " . $conn->error;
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
  <form class="formulario-sucursal" action="informacionActualizar.php?id=<?= $informa['intid'] ?>"  method="POST">
    
    <h2 >Registrar nueva informción</h2>

    <label for="vchtitulo">Titulo (Misión o Visión)</label>
    <input type="text" id="vchtitulo" name="vchtitulo" value="<?= htmlspecialchars($informa['vchtitulo']) ?>" required>

    <label for="vchcontenido">Contenido:</label>
    <textarea id="vchcontenido" name="vchcontenido" rows="3"><?= htmlspecialchars($informa['vchcontenido']) ?></textarea>


    <div class="botones">
      <button type="submit" class="guardar">Guardar</button>
      <button type="button" class="cancelar" onclick="window.location.href='informacionEmpresa.php'">Cancelar</button>
    </div>
  </form>
</body>
</html>

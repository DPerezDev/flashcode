<?php
include_once 'conexion.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validar campos obligatorios
    if (empty($_POST['vchNo_Serie']) || empty($_POST['vchNombre']) || empty($_POST['floPrecioUnitario']) || empty($_POST['floPrecioCompra'])) {
        echo "<script>alert('Por favor completa los campos obligatorios.');</script>";
    } else {
        // Manejo de imagen
        $nombreImagen = null;

        if (isset($_FILES['vchImagen']) && $_FILES['vchImagen']['error'] === UPLOAD_ERR_OK) {
            $directorio = __DIR__ . '/img/'; // Carpeta donde se guardarán las imágenes
            if (!is_dir($directorio)) {
                mkdir($directorio, 0777, true); // Crea la carpeta si no existe
            }

            $nombreImagen = basename($_FILES['vchImagen']['name']); // solo el nombre del archivo
            $rutaDestino = $directorio . $nombreImagen;

            // Mueve la imagen al directorio "img/"
            if (!move_uploaded_file($_FILES['vchImagen']['tmp_name'], $rutaDestino)) {
                echo "<script>alert('Error al subir la imagen.');</script>";
                $nombreImagen = null;
            }
        }

        // Insertar el producto
        $sql = "INSERT INTO tblproductos 
        (vchNo_Serie, vchNombre, vchDescripcion, floPrecioUnitario, floPrecioCompra, intStock, intid_Categoria, intid_Marca, intid_Cobertura, vchImagen, Estado)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssddiiisss",
            $_POST['vchNo_Serie'],
            $_POST['vchNombre'],
            $_POST['vchDescripcion'],
            $_POST['floPrecioUnitario'],
            $_POST['floPrecioCompra'],
            $_POST['intStock'],
            $_POST['intid_Categoria'],
            $_POST['intid_Marca'],
            $_POST['intid_Cobertura'],
            $nombreImagen
        );
        
        if ($stmt->execute()) {
            header("Location: menuAdministrador.php?agregado=1");
            exit;
        } else {
            echo "Error al agregar producto: " . $conn->error;
        }
    }
}

// Consultar categorías, marcas y coberturas
$categorias = $conn->query("SELECT intid_Categoria, vchNombre FROM tblcategoria ORDER BY vchNombre ASC");
$marcas = $conn->query("SELECT intid_Marca, vchNombre FROM tblmarcas ORDER BY vchNombre ASC");
$coberturas = $conn->query("SELECT intid_Cobertura, vchTipoCobertura FROM tblcobertura ORDER BY vchTipoCobertura ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Nuevo Producto</title>
  <link rel="stylesheet" href="estiloAdmin.css">
  
</head>
<body class="producto-nuevo-body">

  <form class="formularioProductos" action="producto_nuevo.php" method="POST" enctype="multipart/form-data">
    <h2>Registrar nuevo producto</h2>

    <label for="vchNo_Serie">Número de serie:</label>
    <input type="text" id="vchNo_Serie" name="vchNo_Serie" required>

    <label for="vchNombre">Nombre:</label>
    <input type="text" id="vchNombre" name="vchNombre" required>

    <label for="vchDescripcion">Descripción:</label>
    <textarea id="vchDescripcion" name="vchDescripcion" rows="3"></textarea>

    <label for="floPrecioCompra">Precio de compra:</label>
    <input type="number" step="0.01" id="floPrecioCompra" name="floPrecioCompra" required>

    <label for="floPrecioUnitario">Precio de venta:</label>
    <input type="number" step="0.01" id="floPrecioUnitario" name="floPrecioUnitario" required>

    <label for="intStock">Stock inicial:</label>
    <input type="number" id="intStock" name="intStock" value="0" min="0">

    <label for="intid_Categoria">Categoría:</label>
    <select id="intid_Categoria" name="intid_Categoria" required>
      <option value="">-- Selecciona --</option>
      <?php while($cat = $categorias->fetch_assoc()): ?>
        <option value="<?= $cat['intid_Categoria'] ?>"><?= htmlspecialchars($cat['vchNombre']) ?></option>
      <?php endwhile; ?>
    </select>

    <label for="intid_Marca">Marca:</label>
    <select id="intid_Marca" name="intid_Marca" required>
      <option value="">-- Selecciona --</option>
      <?php while($mar = $marcas->fetch_assoc()): ?>
        <option value="<?= $mar['intid_Marca'] ?>"><?= htmlspecialchars($mar['vchNombre']) ?></option>
      <?php endwhile; ?>
    </select>

    <label for="intid_Cobertura">Cobertura:</label>
    <select id="intid_Cobertura" name="intid_Cobertura" required>
      <option value="">-- Selecciona --</option>
      <?php while($cob = $coberturas->fetch_assoc()): ?>
        <option value="<?= $cob['intid_Cobertura'] ?>"><?= htmlspecialchars($cob['vchTipoCobertura']) ?></option>
      <?php endwhile; ?>
    </select>

    <label for="vchImagen">Imagen del producto:</label>
    <input type="file" id="vchImagen" name="vchImagen" accept="image/*" required>

    <div class="botones">
      <button type="submit" class="guardar">Guardar</button>
      <button type="button" class="cancelar" onclick="window.location.href='menuAdministrador.php'">Cancelar</button>
    </div>
  </form>
</body>
</html>

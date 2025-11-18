<?php
include_once 'conexion.php';


if (!isset($_GET['id'])) {
    header("Location: menuAdministrador.php");
    exit;
}

$id = $_GET['id'];


$sql = "SELECT * FROM tblproductos WHERE vchNo_Serie = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    echo "<script>alert('Producto no encontrado'); window.location='menuAdministrador.php';</script>";
    exit;
}

$producto = $resultado->fetch_assoc();


$marcas = $conn->query("SELECT intid_Marca, vchNombre FROM tblmarcas ORDER BY vchNombre ASC");
$categorias = $conn->query("SELECT intid_Categoria, vchNombre FROM tblcategoria ORDER BY vchNombre ASC");


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

   
    $nombreImagen = $producto['vchImagen'];

   
    if (isset($_FILES['vchImagen']) && $_FILES['vchImagen']['error'] === UPLOAD_ERR_OK) {
        $directorio = __DIR__ . '/img/';
        if (!is_dir($directorio)) {
            mkdir($directorio, 0777, true);
        }

        $nombreImagenNuevo = basename($_FILES['vchImagen']['name']);
        $rutaDestino = $directorio . $nombreImagenNuevo;

        if (move_uploaded_file($_FILES['vchImagen']['tmp_name'], $rutaDestino)) 
        {
            $nombreImagen = $nombreImagenNuevo; 
        } 
        else 
        {
            echo "<script>alert('⚠️ No se pudo mover la imagen al directorio.');</script>";
        }
    }

   
    $sqlUpdate = "UPDATE tblproductos 
    SET intid_Marca=?, intid_Categoria=?, vchNombre=?, vchDescripcion=?, 
    vchImagen=?, floPrecioUnitario=?, intStock=?, floPrecioCompra=? 
    WHERE vchNo_Serie=?";
    $stmtUpdate = $conn->prepare($sqlUpdate);
    if (!$stmtUpdate) {
        die("Error en prepare: " . $conn->error);
    }

    $stmtUpdate->bind_param(
        "iisssdiis",
        $_POST['intid_Marca'],
        $_POST['intid_Categoria'],
        $_POST['vchNombre'],
        $_POST['vchDescripcion'],
        $nombreImagen, 
        $_POST['floPrecioUnitario'],
        $_POST['intStock'],
        $_POST['floPrecioCompra'],
        $id
    );

    if ($stmtUpdate->execute()) {
        echo "<script>alert(' Producto actualizado correctamente'); window.location='menuAdministrador.php';</script>";
        exit;
    } else {
        echo "<pre>Error al actualizar: " . $stmtUpdate->error . "</pre>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <link rel="stylesheet" href="estiloAdmin.css">
   
</head>
<body class="sucursalesBody">

<form class="formulario-sucursal" method="POST" action="" enctype="multipart/form-data">
    <h2>Editar producto</h2>

    <label>No. Serie:</label>
    <input type="text" name="vchNo_Serie" value="<?= htmlspecialchars($producto['vchNo_Serie']) ?>" readonly>

    <label>Marca:</label>
    <select name="intid_Marca" required>
        <?php while($m = $marcas->fetch_assoc()): ?>
            <option value="<?= $m['intid_Marca'] ?>" <?= $m['intid_Marca'] == $producto['intid_Marca'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($m['vchNombre']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Categoría:</label>
    <select name="intid_Categoria" required>
        <?php while($c = $categorias->fetch_assoc()): ?>
            <option value="<?= $c['intid_Categoria'] ?>" <?= $c['intid_Categoria'] == $producto['intid_Categoria'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['vchNombre']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Nombre:</label>
    <input type="text" name="vchNombre" value="<?= htmlspecialchars($producto['vchNombre']) ?>" required>

    <label>Descripción:</label>
    <textarea name="vchDescripcion" rows="3"><?= htmlspecialchars($producto['vchDescripcion']) ?></textarea>

    <label>Imagen actual:</label>
    <div class="preview">
        <?php if (!empty($producto['vchImagen'])): ?>
            <img src="img/<?= htmlspecialchars($producto['vchImagen']) ?>" alt="Imagen actual del producto">
        <?php else: ?>
            <p><i>Sin imagen</i></p>
        <?php endif; ?>
    </div>

    <label>Nueva imagen (opcional):</label>
    <input type="file" name="vchImagen" accept="image/*">

    <label>Precio Unitario:</label>
    <input type="number" step="0.01" name="floPrecioUnitario" value="<?= htmlspecialchars($producto['floPrecioUnitario']) ?>" required>

    <label>Stock:</label>
    <input type="number" name="intStock" value="<?= htmlspecialchars($producto['intStock']) ?>" required>

    <label>Precio Compra:</label>
    <input type="number" step="0.01" name="floPrecioCompra" value="<?= htmlspecialchars($producto['floPrecioCompra']) ?>" required>

    <div class="botones">
        <button type="submit" class="guardar">Guardar</button>
        <button type="button" class="cancelar" onclick="window.location.href='menuAdministrador.php'">Cancelar</button>
    </div>
</form>

</body>
</html>

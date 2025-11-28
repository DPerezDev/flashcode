<?php
include_once 'conexion.php';
session_start();

if (!isset($_GET['id'])) {
    die("ID inválido");
}

$id = $_GET['id'];

$sql = "SELECT * FROM tblproductos WHERE vchNo_Serie = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id);
$stmt->execute();
$producto = $stmt->get_result()->fetch_assoc();

if (!$producto) {
    die("Producto no encontrado");
}

$marcas = $conn->query("SELECT * FROM tblmarcas ORDER BY vchNombre ASC");
$categorias = $conn->query("SELECT * FROM tblcategoria ORDER BY vchNombre ASC");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $marca = $_POST['intid_Marca'];
    $categoria = $_POST['intid_Categoria'];
    $nombre = $_POST['vchNombre'];
    $descripcion = $_POST['vchDescripcion'];
    $precio = $_POST['floPrecioUnitario'];
    $stock = $_POST['intStock'];
    $precioCompra = $_POST['floPrecioCompra'];

    $nuevaImagen = $producto['vchImagen'];

    if (isset($_FILES['vchImagen']) && $_FILES['vchImagen']['error'] === UPLOAD_ERR_OK) {

        $nombreOriginal = $_FILES['vchImagen']['name'];
        $carpetaDestino = __DIR__ . '/ComercializadoraLL/img/';

        if (!is_dir($carpetaDestino)) {
            mkdir($carpetaDestino, 0777, true);
        }

        $rutaFinal = $carpetaDestino . $nombreOriginal;

        if (move_uploaded_file($_FILES['vchImagen']['tmp_name'], $rutaFinal)) {
            $nuevaImagen = $nombreOriginal;
        } else {
            die("Error al subir la imagen. Ruta intentada: " . $rutaFinal);
        }
    }

    $sql = "UPDATE tblproductos 
            SET intid_Marca = ?, intid_Categoria = ?, vchNombre = ?, vchDescripcion = ?, 
                vchImagen = ?, floPrecioUnitario = ?, intStock = ?, floPrecioCompra = ?
            WHERE vchNo_Serie = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iisssdids", 
        $marca, 
        $categoria, 
        $nombre, 
        $descripcion, 
        $nuevaImagen,
        $precio,
        $stock,
        $precioCompra,
        $id
    );

    if ($stmt->execute()) {
        header("Location: menuAdministrador.php?msj=actualizado");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <link rel="stylesheet" href="estiloAdmin.css?=<?php echo time()?>">
</head>
<body>

<header class="header-admin">
    <div class="contenedor-header">
        <a href="menuAdministrador.php"><img src="https://comercializadorall.grupoctic.com/ComercializadoraLL/img/whitelogo.png" class="logo"></a>

        <nav class="nav-admin">
            <a href="menuAdministrador.php" class="active">Productos</a>
            <a href="ventas.php">Ventas</a>
            <a href="compra.php">Compras</a>
            <a href="categorias.php">Categorías</a>
            <a href="marcas.php">Marcas</a>
            <a href="proveedores.php">Proveedores</a>
            <a href="listaSucursales.php">Sucursales</a>
            <a href="informacionEmpresa.php">Información</a>
            <a href="clientes.php">Clientes</a>
            <a href="preguntasFrecuentes.php">FAQ</a>
            <a href="contactoLista.php">Contacto</a>
        </nav>

        <div class="user-menu">
            <img src="https://comercializadorall.grupoctic.com/ComercializadoraLL/img/profileicon.jpg" class="profileicon">
            <div class="menu">
                <?php if(isset($_SESSION['usuario_id'])): ?>
                    <a href="perfil.php">Mi cuenta</a>
                    <a href="cerrar_sesion.php">Cerrar Sesión</a>
                <?php else: ?>
                    <a href="login.html">Iniciar sesión</a>
                    <a href="signup.html">Registrarse</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>

<div class="container">
<main class="main">

<form class="panelP-formularioProductos" method="POST" enctype="multipart/form-data">
    <h2>Editar producto</h2>

    <label>No. Serie:</label>
    <input type="text" value="<?= htmlspecialchars($producto['vchNo_Serie']) ?>" readonly>

    <label>Marca:</label>
    <select name="intid_Marca" required>
        <?php while($m = $marcas->fetch_assoc()): ?>
            <option value="<?= htmlspecialchars($m['intid_Marca']) ?>" <?= $m['intid_Marca'] == $producto['intid_Marca'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($m['vchNombre']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Categoría:</label>
    <select name="intid_Categoria" required>
        <?php while($c = $categorias->fetch_assoc()): ?>
            <option value="<?= htmlspecialchars($c['intid_Categoria']) ?>" <?= $c['intid_Categoria'] == $producto['intid_Categoria'] ? 'selected' : '' ?>>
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
        <img src="https://comercializadorall.grupoctic.com/ComercializadoraLL/img/<?= htmlspecialchars($producto['vchImagen']) ?>" width="150">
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

</main>
</div>

<footer>
    <div class="linksFooter">
        <a>© 2025 FlashCode — Sistema de Ventas</a>
    </div>
</footer>

</body>
</html>

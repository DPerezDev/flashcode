<?php
include_once 'conexion.php';
session_start();


if ($_SERVER['REQUEST_METHOD'] === 'POST') 
{
    $nombre = $_POST['vchNombre'];

    $sql = "INSERT INTO tblcategoria (vchNombre) VALUES (?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $nombre);

    if ($stmt->execute()) {
        header("Location: categorias.php?agregado=1");
        exit;
    } else {
        echo "Error al agregar la categoría.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Nueva Categoría</title>
  <link rel="stylesheet" href="estiloAdmin.css?=<?php echo time()?>">
</head>

<body>

<header class="header-admin">
  <div class="contenedor-header">
    <a href="menuAdministrador.php">
      <img src="https://comercializadorall.grupoctic.com/ComercializadoraLL/img/whitelogo.png" alt="Logo" class="logo">
    </a>

    <nav class="nav-admin">
      <a href="menuAdministrador.php">Productos</a>
      <a href="ventas.php">Ventas</a>
      <a href="compra.php">Compras</a>
      <a href="categorias.php" class="active">Categorías</a>
      <a href="marcas.php">Marcas</a>
      <a href="proveedores.php">Proveedores</a>
      <a href="listaSucursales.php">Sucursales</a>
      <a href="informacionEmpresa.php">Información</a>
      <a href="clientes.php">Clientes</a>
      <a href="preguntasFrecuentes.php">FAQ</a>
      <a href="contactoLista.php">Contacto</a>
    </nav>

    <div class="user-menu">
        <img src="https://comercializadorall.grupoctic.com/ComercializadoraLL/img/profileicon.jpg" alt="Perfil" class="profileicon">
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


    <form class="panelP-formularioProductos" action="categoria_nueva.php" method="POST">
        <h2>Nueva Categoría</h2>

        <label for="vchNombre">Nombre de categoría:</label>
        <input type="text" id="vchNombre" name="vchNombre"
               pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+"
               maxlength="40"
               required>

        <div class="botones">
            <button type="submit" class="guardar">Guardar</button>
            <button type="button" class="cancelar" onclick="window.location.href='categorias.php'">Cancelar</button>
        </div>
    </form>


<footer>
    <div class="linksFooter">
        <a>© 2025 FlashCode — Sistema de Ventas</a>
    </div>
</footer>

</body>
</html>

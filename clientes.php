<?php

include_once 'conexion.php';
session_start();

$pagina = basename($_SERVER['PHP_SELF']);
$busqueda = isset($_GET['buscar']) ? trim($_GET['buscar']) : "";

// PARA TARJETAS
$totalClientes = $conn->query("SELECT COUNT(*) AS total FROM tblusuario WHERE vchRol='Cliente'")->fetch_assoc()['total'];
$activos = $conn->query("SELECT COUNT(*) AS activos FROM tblusuario WHERE vchRol='Cliente' AND Estado=1")->fetch_assoc()['activos'];
$inactivos = $conn->query("SELECT COUNT(*) AS inactivos FROM tblusuario WHERE vchRol='Cliente' AND Estado=0")->fetch_assoc()['inactivos'];

$sql_base = "SELECT id_usuario, vchnombre, vchapellido, vchcorreo, Estado 
             FROM tblusuario 
             WHERE vchRol = 'Cliente'";

if ($busqueda != "") 
{
    $sql = $sql_base . " AND (vchnombre LIKE ? OR vchapellido LIKE ? OR vchcorreo LIKE ?)
                        ORDER BY id_usuario ASC";

    $stmt = $conn->prepare($sql);

    $param = "%$busqueda%";
    $stmt->bind_param("sss", $param, $param, $param);

    $stmt->execute();
    $resultado = $stmt->get_result();

} else {

    $sql = $sql_base . " ORDER BY id_usuario ASC";
    $resultado = $conn->query($sql);
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Clientes - Sistema de ventas</title>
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
            <a href="categorias.php">Categorías</a>
            <a href="marcas.php">Marcas</a>
            <a href="proveedores.php">Proveedores</a>
            <a href="listaSucursales.php">Sucursales</a>
            <a href="informacionEmpresa.php">Información</a>
            <a href="clientes.php" class="active">Clientes</a>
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
<div class="container">

        <main class="main">

        <h2>Clientes registrados</h2>

                <div class="cards">
            <div class="card">
                <h3>Total clientes</h3>
                <p class="big"><?= htmlspecialchars($totalClientes) ?></p>
            </div>

            <div class="card success">
                <h3>Activos</h3>
                <p class="big"><?= htmlspecialchars($activos) ?></p>
            </div>

            <div class="card warning">
                <h3>Inactivos</h3>
                <p class="big"><?= htmlspecialchars($inactivos) ?></p>
            </div>
        </div>

                <div class="productos-superior">
            <form method="GET" action="clientes.php" class="productos-buscar">

                <input type="search"
                       name="buscar"
                       value="<?= htmlspecialchars($busqueda) ?>"
                       placeholder="Buscar por nombre, apellido o correo...">
                                <button type="submit" class="btn-superior buscar">🔍 Buscar</button>

                <?php if ($busqueda != ""): ?>
                    <button type="button" class="btn-superior limpiar"
                            onclick="window.location.href='clientes.php'">
                        Limpiar
                    </button>
                <?php endif; ?>

            </form>
        </div>

                <div class="panel table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Correo Electrónico</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($resultado && $resultado->num_rows > 0): ?>
                        <?php while ($fila = $resultado->fetch_assoc()): ?>
                            <tr class="<?= $fila['Estado'] == 0 ? 'inactivo' : '' ?>">

                                <td><?= htmlspecialchars($fila['id_usuario']) ?></td>
                                <td><?= htmlspecialchars($fila['vchnombre']) ?></td>
                                <td><?= htmlspecialchars($fila['vchapellido']) ?></td>
                                <td><?= htmlspecialchars($fila['vchcorreo']) ?></td>
                                <td><?= $fila['Estado'] == 1 ? 'Activo' : 'Inactivo' ?></td>

                                <td>

                                                                        <button class="guardar"
                                        onclick="window.location.href='cliente_actualizar.php?id=<?= urlencode($fila['id_usuario']) ?>'">
                                        Editar
                                    </button>

                                    <?php if ($fila['Estado'] == 1): ?>
                                                                        <button class="cancelar"
                                        onclick="if(confirm('¿Desactivar este cliente?')) 
                                        window.location.href='clienteBaja.php?id=<?= urlencode($fila['id_usuario']) ?>&estado=0'">
                                        Baja
                                    </button>
                                    <?php else: ?>
                                                                        <button class="activar"
                                        onclick="if(confirm('¿Activar este cliente?')) 
                                        window.location.href='clienteBaja.php?id=<?= urlencode($fila['id_usuario']) ?>&estado=1'">
                                        Activar
                                    </button>
                                    <?php endif; ?>

                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">No se encontraron clientes registrados.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>

            </table>
        </div>

    </main>

</div>

<footer>
    <div class="linksFooter">  
        <a>© 2025 FlashCode — Sistema de Ventas</a>
    </div>
</footer>

</body>
</html>

<?php
include('conexion.php');
session_start();

if (!isset($_GET['id'])) {
    echo "<h3>Error: No se especificó la venta.</h3>";
    exit;
}

$id_venta = $_GET['id'];

$sql = "SELECT 
            v.id_Ventas, 
            CONCAT(c.vchNombre, ' ', c.vchApellido_Paterno, ' ', c.vchApellido_Materno) AS nombre_cliente,
            v.Fecha_Venta, 
            v.Total_Venta
        FROM tblventas v
        LEFT JOIN tblcliente c ON v.id_Cliente = c.intid_Cliente
        WHERE v.id_Ventas = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_venta);
$stmt->execute();
$venta = $stmt->get_result()->fetch_assoc();

if (!$venta) {
    echo "<h3>Error: Venta no encontrada.</h3>";
    exit;
}

$sql_detalle = "SELECT 
                    d.No_Serie, 
                    p.vchNombre AS producto, 
                    p.vchDescripcion AS descripcion,
                    d.Cantidad, 
                    d.PrecioUnitario, 
                    d.Subtotal
                FROM tbldetalleventa d
                INNER JOIN tblproductos p ON d.No_Serie = p.vchNo_Serie
                WHERE d.id_ventas = ?";
$stmt_det = $conn->prepare($sql_detalle);
$stmt_det->bind_param("i", $id_venta);
$stmt_det->execute();
$resultado_detalle = $stmt_det->get_result();

$detalle_array = $resultado_detalle->fetch_all(MYSQLI_ASSOC);
$total_items = 0;

foreach ($detalle_array as $fila) {
    $total_items += $fila['Cantidad']; 
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle de Venta #<?= htmlspecialchars($venta['id_Ventas']) ?></title>
    <link rel="stylesheet" href="estiloAdmin.css?=<?php echo time()?>">
</head>
<body>

<header class="header-admin">
    <div class="contenedor-header">
        <a href="menuAdministrador.php"><img src="https://comercializadorall.grupoctic.com/ComercializadoraLL/img/whitelogo.png" alt="Logo" class="logo"></a>
        <nav class="nav-admin">
            <a href="menuAdministrador.php">Productos</a>
            <a href="ventas.php" class="active">Ventas</a>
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
        <h2> Detalle de la Venta <?= htmlspecialchars($venta['id_Ventas']) ?></h2>

        <div class="cards">
            <div class="card">
                <h3>Cliente</h3>
                <p class="big"><?= htmlspecialchars($venta['nombre_cliente'] ?: 'N/A') ?></p>
            </div>
            <div class="card">
                <h3>Fecha Venta</h3>
                <p class="big"><?= htmlspecialchars($venta['Fecha_Venta']) ?></p>
            </div>
            <div class="card">
                <h3>Total Productos</h3>
                <p class="big"><?= htmlspecialchars($total_items) ?></p>
            </div>
            <div class="card success">
                <h3>Total Venta</h3>
                <p class="big">$<?= number_format($venta['Total_Venta'], 2) ?></p>
            </div>
        </div>

        <div class="panel table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No. Serie</th>
                        <th>Producto</th>
                        <th>Descripción</th>
                        <th>Precio Unitario</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($detalle_array)): ?>
                        <?php foreach($detalle_array as $fila): ?>
                            <tr>
                                <td><?= htmlspecialchars($fila['No_Serie']) ?></td>
                                <td><?= htmlspecialchars($fila['producto']) ?></td>
                                <td><?= htmlspecialchars($fila['descripcion']) ?></td>
                                <td>$<?= number_format($fila['PrecioUnitario'], 2) ?></td>
                                <td><?= htmlspecialchars($fila['Cantidad']) ?></td>
                                <td>$<?= number_format($fila['Subtotal'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6">No hay productos registrados en esta venta.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="productos-superior">
            <button class="btn-superior" onclick="window.location.href='compra.php'">Volver al listado</button>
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

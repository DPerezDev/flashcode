<?php
include_once 'conexion.php';

$pagina = basename($_SERVER['PHP_SELF']);
$busqueda = isset($_GET['buscar']) ? trim($_GET['buscar']) : "";

if ($busqueda != "") {
    $sql = "SELECT * FROM tblproveedor 
            WHERE vchNombre LIKE ? 
               OR vchApellido_Paterno LIKE ? 
               OR vchApellido_Materno LIKE ? 
               OR vchRazon_Social LIKE ? 
               OR vchCorreo LIKE ? 
            ORDER BY vchNombre ASC";
    $stmt = $conn->prepare($sql);
    $param = "%$busqueda%";
    $stmt->bind_param("sssss", $param, $param, $param, $param, $param);
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    $sql = "SELECT * FROM tblproveedor ORDER BY vchNombre ASC";
    $resultado = $conn->query($sql);
}

$totalProveedores = $conn->query("SELECT COUNT(*) AS total FROM tblproveedor")->fetch_assoc()['total'];
$conDeuda = 0; 

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Proveedores - Sistema de Ventas</title>
  <link rel="stylesheet" href="estiloAdmin.css">
</head>
<body>

<header class="topbar">
  <div class="brand">
    <div class="logo"></div>
    <div class="brand-text">
      <h1>FlashCode</h1>
      <small>Panel admin</small>
    </div>
  </div>
  <div class="user">
    <span>Administrador</span>
    <a class="btn-ghost" href="login.html">Cerrar sesión</a>
  </div>
</header>

<div class="container">
  <aside class="sidebar">
    <nav>
      <ul>
         <li class="<?= ($pagina == 'menuAdministrador.php') ? 'active' : '' ?>">
          <a href="menuAdministrador.php"> Productos</a>
        </li>

         <li class="<?= ($pagina == 'ventas.php') ? 'active' : '' ?>">
          <a href="ventas.php"> Ventas</a>
        </li>

        <li class="<?= ($pagina == 'compra.php') ? 'active' : '' ?>">
          <a href="compra.php"> Compras</a>
        </li>

        <li class="<?= ($pagina == 'categorias.php') ? 'active' : '' ?>">
          <a href="categorias.php"> Categorías</a>
        </li>

        <li class="<?= ($pagina == 'marcas.php') ? 'active' : '' ?>">
          <a href="marcas.php"> Marcas</a>
        </li>

        <li class="<?= ($pagina == 'proveedores.php') ? 'active' : '' ?>">
          <a href="proveedores.php"> Proveedores</a>
        </li>

        <li class="<?= ($pagina == 'listaSucursales.php') ? 'active' : '' ?>">
          <a href="listaSucursales.php"> Sucursales</a>
        </li>

        <li class="<?= ($pagina == 'informacionEmpresa.php') ? 'active' : '' ?>">
          <a href="informacionEmpresa.php"> Informacion de la empresa</a>
        </li>
      </ul>
    </nav>
  </aside>

  <main class="main">
    <h2>Proveedores registrados</h2>

    <div class="cards">
      <div class="card">
        <h3>Total Proveedores</h3>
        <p class="big"><?= $totalProveedores ?></p>
      </div>
      <div class="card warning">
        <h3>Con Deuda</h3>
        <p class="big"><?= $conDeuda ?></p>
      </div>
    </div>

    <div class="productos-superior">
      <button class="btn-superior" onclick="window.location.href='proveedor_nuevo.php'">Nuevo proveedor</button>

      <form method="GET" action="proveedores.php"class="productos-buscar">
        <input type="search" name="buscar" value="<?= htmlspecialchars($busqueda) ?>" 
          placeholder="Buscar proveedor...">

        <button type="submit" class="btn-superior buscar">🔍 Buscar</button>

        <?php if ($busqueda != ""): ?>
          <button type="button" class="btn-superior limpiar" onclick="window.location.href='proveedores.php'">Limpiar</button>
        <?php endif; ?>
      </form>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>RFC</th>
            <th>Nombre Completo</th>
            <th>Teléfono</th>
            <th>Correo</th>
            <th>Razón Social</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($resultado && $resultado->num_rows > 0): ?>
            <?php while ($fila = $resultado->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($fila['vchRFC']) ?></td>
                <td><?= htmlspecialchars($fila['vchNombre'] . " " . $fila['vchApellido_Paterno'] . " " . $fila['vchApellido_Materno']) ?></td>
                <td><?= htmlspecialchars($fila['vchTelefono']) ?></td>
                <td><?= htmlspecialchars($fila['vchCorreo']) ?></td>
                <td><?= htmlspecialchars($fila['vchRazon_Social']) ?></td>
                <td>
                  <button class="small" onclick="window.location.href='proveedor_actualizar.php?id=<?= $fila['vchRFC'] ?>'">Editar</button>
                  <button class="small danger" onclick="if(confirm('¿Seguro de eliminar este proveedor?')) window.location.href='proveedor_eliminar.php?id=<?= $fila['vchRFC'] ?>'">Eliminar</button>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="6">No se encontraron resultados.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>

<footer class="footer">
  <small>© 2025 FlashCode — Sistema de Ventas</small>
</footer>

</body>
</html>

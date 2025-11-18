<?php
  include_once 'conexion.php';

  
  $pagina = basename($_SERVER['PHP_SELF']);

  $busqueda = isset($_GET['buscar']) ? trim($_GET['buscar']) : "";

  if ($busqueda != "") 
  {
      $sql = "SELECT * FROM tblproductos 
              WHERE vchNombre LIKE ? 
                OR vchDescripcion LIKE ? 
                OR vchNo_Serie LIKE ?
              ORDER BY vchNombre ASC";
      $stmt = $conn->prepare($sql);
      $param = "%$busqueda%";
      $stmt->bind_param("sss", $param, $param, $param);
      $stmt->execute();
      $resultado = $stmt->get_result();
  } else {
      $sql = "SELECT * FROM tblproductos ORDER BY vchNombre ASC";
      $resultado = $conn->query($sql);
  }

  $totalProductos = $conn->query("SELECT COUNT(*) AS total FROM tblproductos")->fetch_assoc()['total'];
  $activos = $conn->query("SELECT COUNT(*) AS activos FROM tblproductos WHERE Estado = 1")->fetch_assoc()['activos'];
  $inactivos = $conn->query("SELECT COUNT(*) AS inactivos FROM tblproductos WHERE Estado = 0")->fetch_assoc()['inactivos'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Productos - Sistema de Ventas</title>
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
    <h2>Productos registrados</h2>

    <div class="cards">
      <div class="card">
        <h3>Total productos</h3>
        <p class="big"><?= $totalProductos ?></p>
      </div>
      <div class="card success">
        <h3>Activos</h3>
        <p class="big"><?= $activos ?></p>
      </div>
      <div class="card warning">
        <h3>Inactivos</h3>
        <p class="big"><?= $inactivos ?></p>
      </div>
    </div>

    <div class="productos-superior">
      <button class="btn-superior" onclick="window.location.href='producto_nuevo.php'">Nuevo producto</button>

      <form method="GET" action="menuAdministrador.php" class="productos-buscar">
        <input type="search" name="buscar" value="<?= htmlspecialchars($busqueda) ?>" 
          placeholder="Buscar producto...">

        <button type="submit" class="btn-superior buscar">🔍 Buscar</button>

        <?php if ($busqueda != ""): ?>
          <button type="button" class="btn-superior limpiar" onclick="window.location.href='menuAdministrador.php'">Limpiar</button>
        <?php endif; ?>
      </form>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>N° Serie</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio Venta</th>
            <th>Stock</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($resultado && $resultado->num_rows > 0): ?>
            <?php while ($fila = $resultado->fetch_assoc()): ?>
              <tr class="<?= $fila['Estado'] == 0 ? 'inactivo' : '' ?>">
                <td><?= htmlspecialchars($fila['vchNo_Serie']) ?></td>
                <td><?= htmlspecialchars($fila['vchNombre']) ?></td>
                <td><?= htmlspecialchars($fila['vchDescripcion']) ?></td>
                <td>$<?= number_format($fila['floPrecioUnitario'], 2) ?></td>
                <td><?= htmlspecialchars($fila['intStock']) ?></td>
                <td><?= $fila['Estado'] == 1 ? 'Activo' : 'Inactivo' ?></td>
                <td>
                  <button class="small" onclick="window.location.href='producto_actualizar.php?id=<?= $fila['vchNo_Serie'] ?>'">Editar</button>

                  <?php if ($fila['Estado'] == 1): ?>
                    <button class="small danger" onclick="if(confirm('¿Dar de baja este producto?')) window.location.href='producto_baja.php?id=<?= $fila['vchNo_Serie'] ?>&estado=0'">baja</button>
                  <?php else: ?>
                    <button class="small success" onclick="if(confirm('¿Activar este producto?')) window.location.href='producto_baja.php?id=<?= $fila['vchNo_Serie'] ?>&estado=1'">Activar</button>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="7">No se encontraron productos.</td></tr>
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

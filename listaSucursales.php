<?php
    include_once "conexion.php";

    $pagina = basename($_SERVER['PHP_SELF']);


    $sql = "SELECT intid, vchnombre, vchdireccion, vchciudad, vchtelefono, vchhorario, vchlink_mapa 
            FROM tblsucursales ORDER BY vchnombre ASC";
    $resultado = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Sucursales - Sistema de Ventas</title>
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
    <h2>Lista de sucursales</h2>

    <button class="btn" style="width:180px;" onclick="window.location.href='agregarSucursal.php'">
      ➕ Nueva sucursal
    </button>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Nombre</th>
            <th>Dirección</th>
            <th>Ciudad</th>
            <th>Teléfono</th>
            <th>Horario</th>
            <th>Acciones</th>
          </tr>
        </thead>

        <tbody>
        <?php if ($resultado->num_rows > 0): ?>
            <?php while ($fila = $resultado->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($fila['vchnombre']) ?></td>
                <td><?= htmlspecialchars($fila['vchdireccion']) ?></td>
                <td><?= htmlspecialchars($fila['vchciudad']) ?></td>
                <td><?= htmlspecialchars($fila['vchtelefono']) ?></td>
                <td><?= htmlspecialchars($fila['vchhorario']) ?></td>
                <td>
                  <button class="small"
                    onclick="window.location.href='editarSucursal.php?id=<?= $fila['intid'] ?>'">
                    Editar
                  </button>

                  <button class="small danger"
                    onclick="if(confirm('¿Eliminar sucursal?')) window.location.href='eliminarSucursal.php?id=<?= $fila['intid'] ?>'">
                    Eliminar
                  </button>
                </td>
              </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6">No hay sucursales registradas.</td></tr>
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

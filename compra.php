<?php
include_once 'conexion.php';

  $pagina = basename($_SERVER['PHP_SELF']);

  $busqueda = isset($_GET['buscar']) ? trim($_GET['buscar']) : "";

  if ($busqueda != "") {
      $sql = "SELECT * FROM tblcompra 
              WHERE id_Compra LIKE ? 
                OR RFC LIKE ?
              ORDER BY id_Compra DESC";
      $stmt = $conn->prepare($sql);
      $param = "%$busqueda%";
      $stmt->bind_param("ss", $param, $param);
      $stmt->execute();
      $resultado = $stmt->get_result();
  } else {
      $resultado = $conn->query("SELECT * FROM tblcompra ORDER BY id_Compra DESC");
  }

  $totalCompras = $conn->query("SELECT COUNT(*) AS total FROM tblcompra")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Compras - Sistema de Ventas</title>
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
    <h2>Registro de compras</h2>

    <div class="cards">
      <div class="card">
        <h3>Total de compras</h3>
        <p class="big"><?= $totalCompras ?></p>
      </div>
    </div>

    <div class="productos-superior">
      <button class="btn-superior" onclick="window.location.href='compra_nueva.php'">Nueva compra</button>

      <form method="GET" action="compra.php" class="productos-buscar">
        <input type="search" name="buscar" value="<?= htmlspecialchars($busqueda) ?>" 
          placeholder="Buscar por ID o proveedor" class="input-buscar">
        <button type="submit" class="btn-superior buscar">🔍 Buscar</button>

        <?php if($busqueda!=""): ?>
          <button type="button" class="btn-superior limpiar" onclick="window.location.href='compra.php'">Limpiar</button>
        <?php endif; ?>
      </form>
    </div>

    
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>ID Compra</th>
            <th>Proveedor (RFC)</th>
            <th>Total Compra</th>
            <th>Fecha</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>

        <?php if ($resultado && $resultado->num_rows>0): ?>
          <?php while($compra = $resultado->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($compra['id_Compra']) ?></td>
              <td><?= htmlspecialchars($compra['RFC']) ?></td>
              <td>$<?= number_format($compra['TotalCompra'],2) ?></td>
              <td><?= htmlspecialchars($compra['Fecha']) ?></td>
              <td>
                <button class="small" onclick="window.location.href='compra_ver.php?id=<?= $compra['id_Compra'] ?>'">
                  Ver
                </button>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="5">No se encontraron compras.</td>
          </tr>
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

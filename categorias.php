<?php
include_once 'conexion.php';
  
  $pagina = basename($_SERVER['PHP_SELF']);

  $busqueda = isset($_GET['buscar']) ? trim($_GET['buscar']) : "";


if ($busqueda != "") 
{
    $sql = "SELECT * FROM tblcategoria 
            WHERE intid_Categoria LIKE ? OR vchNombre LIKE ?
            ORDER BY intid_Categoria ASC";
    $stmt = $conn->prepare($sql);
    $param = "%$busqueda%";
    $stmt->bind_param("ss", $param, $param);
    $stmt->execute();
    $resultado = $stmt->get_result();
} else 
  {
    $sql = "SELECT * FROM tblcategoria ORDER BY intid_Categoria ASC";
    $resultado = $conn->query($sql);
  }
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Categorías - Sistema de ventas</title>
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
      <h2>Categorías registradas</h2>

      <div style="display:flex;gap:10px;align-items:center;margin-bottom:12px;"> 
        <button class="btn-superior" onclick="window.location.href='categoria_nueva.php'">Nueva categoría</button>

        <form method="GET" action="categorias.php" style="display:flex;align-items:center;gap:8px;margin:0;">
          <input type="search" name="buscar" value="<?= htmlspecialchars($busqueda) ?>" 
            placeholder="Buscar por ID o nombre..." 
            style="padding:7px;border-radius:6px;border:1px solid #ddd;">

          <button type="submit" class="btn-superior buscar">🔍 Buscar</button>

          <?php if ($busqueda != ""): ?>
            <button type="button" class="btn-superior limpiar" onclick="window.location.href='categorias.php'">Limpiar</button>
          <?php endif; ?>
        </form>
      </div>

    
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Categoría</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($resultado && $resultado->num_rows > 0): ?>
              <?php while ($fila = $resultado->fetch_assoc()): ?>
                <tr>
                  <td><?= $fila['intid_Categoria'] ?></td>
                  <td><?= htmlspecialchars($fila['vchNombre']) ?></td>
                  <td>
                    <button class="small" onclick="window.location.href='categoria_actualizar.php?id=<?= $fila['intid_Categoria'] ?>'">Editar</button>
                    <button class="small danger" onclick="if(confirm('¿Seguro de eliminar esta categoría?')) window.location.href='categoria_eliminar.php?id=<?= $fila['intid_Categoria'] ?>'">Eliminar</button>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="3">No se encontraron resultados.</td></tr>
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

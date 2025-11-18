<?php
  include_once 'conexion.php';

  $busqueda = isset($_GET['buscar']) ? trim($_GET['buscar']) : "";

  if ($busqueda != "") {

      $sql = "SELECT * FROM tblinformacion 
              WHERE intid LIKE ? OR vchtitulo LIKE ?
              ORDER BY intid ASC";

      $stmt = $conn->prepare($sql);

      if (!$stmt) {
          die("Error en prepare: " . $conn->error);
      }

      $param = "%$busqueda%";
      $stmt->bind_param("ss", $param, $param);
      $stmt->execute();
      $resultado = $stmt->get_result();

  } else {
      $sql = "SELECT * FROM tblinformacion ORDER BY intid ASC";
      $resultado = $conn->query($sql);

      if (!$resultado) {
          die("Error en query: " . $conn->error);
      }
  }
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Información de la Empresa - Sistema de ventas</title>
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
          <li class="active"><a href="menuAdministrador.php"> Productos</a></li>
          <li><a href="ventas.html"> Ventas</a></li>
          <li><a href="compra.php"> Compras</a></li>
          <li><a href="categorias.php"> Categorías</a></li>
          <li><a href="marcas.php"> Marcas</a></li>
          <li><a href="proveedores.php"> Proveedores</a></li>
          <li><a href="listaSucursales.php"> Sucursales</a></li>
          <li><a href="informacionEmpresa.php"> Informacion de la empresa</a></li>
        </ul>
      </nav>
    </aside>

    <main class="main">
      <h2>Información de la Empresa</h2>

      <div class="productos-superior">
        <button class="btn-superior" onclick="window.location.href='informacionNueva.php'">Nueva información</button>

        <!-- FORMULARIO DE BUSQUEDA CORREGIDO -->
        <form method="GET" action="informacionEmpresa.php" class="productos-buscar">
          
          <input type="search" 
                 name="buscar" 
                 value="<?= htmlspecialchars($busqueda) ?>" 
                 placeholder="Buscar por ID o título..." 
                 class="input-buscar">

          <button type="submit" class="btn-superior buscar">🔍 Buscar</button>

          <?php if ($busqueda != ""): ?>
            <button type="button" class="btn-superior limpiar" onclick="window.location.href='informacionEmpresa.php'">Limpiar</button>
          <?php endif; ?>
        </form>
      </div>

    
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Título</th>
              <th>Contenido</th>
              <th>Estado</th>
              <th>Fecha Modificación</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($resultado && $resultado->num_rows > 0): ?>
              <?php while ($fila = $resultado->fetch_assoc()): ?>
                <tr class="<?= $fila['Estado'] == 0 ? 'inactivo' : '' ?>">
                  <td><?= $fila['intid'] ?></td>
                  <td><?= htmlspecialchars($fila['vchtitulo']) ?></td>
                  <td><?= htmlspecialchars($fila['vchcontenido']) ?></td>
                  <td><?= $fila['Estado'] == 1 ? 'Activo' : 'Inactivo' ?></td>
                  <td><?= htmlspecialchars($fila['fecha_actualizacion']) ?></td>
                  <td>
                    <button class="small" onclick="window.location.href='informacionActualizar.php?id=<?= $fila['intid'] ?>'">
                      Editar
                    </button>

                    <?php if ($fila['Estado'] == 1): ?>
                      <button class="small danger" 
                              onclick="if(confirm('¿Quieres desactivar esta información?')) window.location.href='informacionBaja.php?id=<?= $fila['intid'] ?>&Estado=0'">
                        Baja
                      </button>
                    <?php else: ?>
                      <button class="small success" 
                              onclick="if(confirm('¿Quieres activar esta información?')) window.location.href='informacionBaja.php?id=<?= $fila['intid'] ?>&Estado=1'">
                        Activar
                      </button>
                    <?php endif; ?>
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

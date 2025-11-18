<?php

  $pagina = basename($_SERVER['PHP_SELF']); 
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Ventas - Siste de ventas</title>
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
          <a href="ventas.html"> Ventas</a>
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
      <h2>Registro de ventas</h2>

      <div style="display:flex;gap:10px;align-items:center;margin-bottom:12px;">
        <button class="btn">Nueva venta</button>
        <input type="search" placeholder="Buscar por ID, cliente o producto" style="padding:7px;border-radius:6px;border:1px solid #ddd;">
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th># Venta</th>
              <th>Cliente</th>
              <th>Items</th>
              <th>Total</th>
              <th>Fecha</th>
              <th>Estado</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>V-1001</td>
              <td>Juan Pérez</td>
              <td>3</td>
              <td>$7,499.00</td>
              <td>2025-10-20</td>
              <td>Completada</td>
              <td>
                <button class="small">Ver</button>
                <button class="small">Imprimir</button>
              </td>
            </tr>

            <tr>
              <td>V-1002</td>
              <td>María López</td>
              <td>1</td>
              <td>$23,499.00</td>
              <td>2025-10-21</td>
              <td>Completada</td>
              <td>
                <button class="small">Ver</button>
                <button class="small">Imprimir</button>
              </td>
            </tr>

            <tr>
              <td>V-1003</td>
              <td>Cliente público</td>
              <td>2</td>
              <td>$1,099.00</td>
              <td>2025-10-22</td>
              <td>Pendiente</td>
              <td>
                <button class="small">Ver</button>
                <button class="small danger">Cancelar</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </main>
  </div>

  <footer class="footer">
    <small>© 2025 TechMarket — Sistema de Ventas Tecnológicas</small>
  </footer>
</body>
</html>

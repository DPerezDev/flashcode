<?php

include_once 'conexion.php';
session_start();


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
    <link rel="stylesheet" href="estiloAdmin.css?=<?php echo time()?>">
</head>
<body>

<header class="header-admin">
    <div class="contenedor-header">
        <a href="menuAdministrador.php">
            <img src="https://comercializadorall.grupoctic.com/ComercializadoraLL/img/whitelogo.png" alt="Logo" class="logo">
        </a>

        <nav class="nav-admin">
            <a href="menuAdministrador.php" class="active">Productos</a>
            <a href="ventas.php">Ventas</a>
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
        <h2>Productos registrados</h2>

        <div class="cards">
            <div class="card">
                <h3>Total productos</h3>
                <p class="big"><?= htmlspecialchars($totalProductos) ?></p>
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

        <div class="panel table-wrap">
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
                                <td class="descripcion"><?= htmlspecialchars($fila['vchDescripcion']) ?></td>
                                <td>$<?= number_format($fila['floPrecioUnitario'], 2) ?></td>
                                <td><?= htmlspecialchars($fila['intStock']) ?></td>
                                
                                <td><?= $fila['Estado'] == 1 ? 'Activo' : 'Inactivo' ?></td>
                                
                                <td class="acciones">
                                    <button class="guardar" onclick="window.location.href='producto_actualizar.php?id=<?= urlencode($fila['vchNo_Serie']) ?>'">Editar</button>

                                    <?php if ($fila['Estado'] == 1): ?>
                                        <button class="cancelar" onclick="if(confirm('¿Dar de baja este producto?')) window.location.href='producto_baja.php?id=<?= urlencode($fila['vchNo_Serie']) ?>&estado=0'">Baja</button>
                                    <?php else: ?>
                                        <button class="activar" onclick="if(confirm('¿Activar este producto?')) window.location.href='producto_baja.php?id=<?= urlencode($fila['vchNo_Serie']) ?>&estado=1'">Activar</button>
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

<!-- BOTÓN DE ACCESIBILIDAD -->
<div class="accesibilidad">
    <button class="btn-accesibilidad" onclick="toggleAccesibilidad()">
        <img src="https://comercializadorall.grupoctic.com/img/Acceso.png" alt="Accesibilidad" class="icono-accesibilidad">
    </button>

    <div class="panel-accesibilidad" id="panelAccesibilidad">
        <button onclick="cambiarTexto(1)">Aumentar Texto</button>
        <button onclick="cambiarTexto(-1)">Disminuir Texto</button>
        <button onclick="restaurarTexto()">Restaurar</button>
        <button onclick="toggleLectura()">Activar Lectura</button>
        <button onclick="leerPaginaCompleta()">Leer Página</button>
        <button onclick="detenerVoz()">Detener Voz</button>
    </div>
</div>


<footer>
    <div class="linksFooter">  
        <a>© 2025 FlashCode — Sistema de Ventas</a>
    </div>
</footer>



<script>
let tamañoActual = 100; // porcentaje inicial

function toggleAccesibilidad() {
    const panel = document.getElementById("panelAccesibilidad");
    panel.style.display = (panel.style.display === "flex") ? "none" : "flex";
}

function cambiarTexto(cambio) {
    tamañoActual += cambio * 10;

    if (tamañoActual < 50) tamañoActual = 50;
    if (tamañoActual > 200) tamañoActual = 200;

    document.body.style.fontSize = tamañoActual + "%";
}

function restaurarTexto() {
    tamañoActual = 100;
    document.body.style.fontSize = "100%";
}

let lecturaActiva = false;

// Función para activar/desactivar lectura al seleccionar texto
function toggleLectura() {
    lecturaActiva = !lecturaActiva;

    if (lecturaActiva) {
        alert("Modo lectura activado. Selecciona cualquier texto para escucharlo.");
    } else {
        alert("Modo lectura desactivado.");
    }
}

// Detecta selección de texto
document.addEventListener("mouseup", () => {
    if (!lecturaActiva) return;

    let texto = window.getSelection().toString().trim();

    if (texto.length > 0) {
        leerTexto(texto);
    }
});

// Función general para leer texto
function leerTexto(texto) {
    detenerVoz(); 

    const mensaje = new SpeechSynthesisUtterance(texto);

    mensaje.lang = "es-MX";
    mensaje.rate = 1;     
    mensaje.pitch = 1;     
    mensaje.volume = 1;    

    speechSynthesis.speak(mensaje);
}

// Leer toda la página completa
function leerPaginaCompleta() {
    let texto = document.body.innerText;
    leerTexto(texto);
}

// Detener la voz
function detenerVoz() {
    if (speechSynthesis.speaking) {
        speechSynthesis.cancel();
    }
}

</script>

</body>
</html>
<?php
include("conexion.php");

$sql = "SELECT * FROM tblsucursales";
$resultado = $conn->query($sql);

// Guardamos todas las sucursales en un array para usar en JS
$sucursales = [];
while ($s = $resultado->fetch_assoc()) {
    $s['vchlink_mapa'] = str_replace("/viewer?", "/embed?", $s['vchlink_mapa']); // convertir a embed
    $sucursales[] = $s;
}

// Tomamos la primera sucursal como predeterminada
$primeraSucursal = $sucursales[0];
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Acerca de - FlashCode</title>
<link rel="stylesheet" href="home.css">
<style>
.card-contacto { border: 1px solid #ccc; padding: 15px; border-radius: 8px; margin-top: 20px; }
iframe { width: 100%; height: 400px; border: 0; margin-top: 20px; }
</style>
</head>
<body>

<header>
<div class="contenedor-header">
    <a href="home.php"><img src="/img/whitelogo.png" alt="Logo" class="logo"></a>
    <nav>
        <a href="home.php" class="nav-link">Inicio</a>
        <a href="celulares.html" class="nav-link">Celulares</a>
        <a href="Accesorios.html" class="nav-link">Accesorios</a>
        <a href="Electrodomesticos.html" class="nav-link">Electrodomésticos</a>
    </nav>
    <a href="profile.html"><img src="/img/profileicon.jpg" alt="Logo" class="profileicon"></a>
</div>
</header>

<main class="acerca-container">
<h1>Nuestras sucursales</h1>

<label for="sucursalSelect"><strong>Selecciona una sucursal:</strong></label>
<select id="sucursalSelect">
<?php foreach ($sucursales as $s) : ?>
    <option value="<?= htmlspecialchars($s['vchlink_mapa']) ?>" 
            data-direccion="<?= htmlspecialchars($s['vchdireccion']) ?>"
            data-ciudad="<?= htmlspecialchars($s['vchciudad']) ?>"
            data-telefono="<?= htmlspecialchars($s['vchtelefono']) ?>"
            data-horario="<?= htmlspecialchars($s['vchhorario']) ?>">
        <?= htmlspecialchars($s['vchnombre']) ?>
    </option>
<?php endforeach; ?>
</select>

<!-- Iframe que mostrará el mapa -->
<iframe id="mapaSucursal" src="<?= $primeraSucursal['vchlink_mapa'] ?>" allowfullscreen="" loading="lazy"></iframe>

<!-- Card de la sucursal seleccionada -->
<div class="card-contacto" id="cardSucursal">
    <h2><?= htmlspecialchars($primeraSucursal['vchnombre']) ?></h2>
    <p><strong>Dirección:</strong> <?= htmlspecialchars($primeraSucursal['vchdireccion']) ?></p>
    <p><strong>Ciudad:</strong> <?= htmlspecialchars($primeraSucursal['vchciudad']) ?></p>
    <p><strong>Teléfono:</strong> <?= htmlspecialchars($primeraSucursal['vchtelefono']) ?></p>
    <p><strong>Horario:</strong> <?= htmlspecialchars($primeraSucursal['vchhorario']) ?></p>
</div>

</main>

<footer>
<div class="linksFooter">
    <a href="AcercaDe.php"><h3>Acerca de</h3></a>
    <a href="quienessomos.html"><h3>Quiénes somos</h3></a>
    <a href="contacto.html"><h3>Contacto</h3></a>
    <a href="ubicacion.html"><h3>Ubicación</h3></a>
</div>
</footer>

<script>
const select = document.getElementById('sucursalSelect');
const mapa = document.getElementById('mapaSucursal');
const card = document.getElementById('cardSucursal');

select.addEventListener('change', () => {
    const opcion = select.selectedOptions[0];

    // Cambiar el src del iframe
    mapa.src = opcion.value;

    // Actualizar la tarjeta
    card.innerHTML = `
        <h2>${opcion.textContent}</h2>
        <p><strong>Dirección:</strong> ${opcion.dataset.direccion}</p>
        <p><strong>Ciudad:</strong> ${opcion.dataset.ciudad}</p>
        <p><strong>Teléfono:</strong> ${opcion.dataset.telefono}</p>
        <p><strong>Horario:</strong> ${opcion.dataset.horario}</p>
    `;
});
</script>

</body>
</html>

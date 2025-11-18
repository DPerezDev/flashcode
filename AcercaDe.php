<?php  
  include('conexion.php');

  $sqlMision = "SELECT vchtitulo,vchcontenido FROM tblinformacion  WHERE vchtitulo = 'Visión' AND estado = 1 LIMIT 1";

  $mision = $conn->query($sqlMision)->fetch_assoc();

  
  $sqlVision = "SELECT vchtitulo,vchcontenido  FROM tblinformacion  WHERE vchtitulo = 'Misión' AND estado = 1 LIMIT 1";
  $vision = $conn->query($sqlVision)->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Acerca de - FlashCode</title>
  <link rel="stylesheet" href="home.css">

</head>
<body>

   <header>
        <div class="contenedor-header">
            <a href="home.php">
			    <img src="/img/whitelogo.png" alt="Logo" class="logo">
			    <h1 class="nombre-pagina">
			    </h1>
		    </a>
            <nav>
                <a href="home.php" class="nav-link">Inicio</a>
                <a href="celulares.html" class="nav-link">Celulares</a>
                <a href="Accesorios.html" class="nav-link">Accesorios</a>
                <a href="Electrodomesticos.html" class="nav-link">Electrodomésticos</a>
            </nav>
            <a href="profile.html">
			    <img src="/img/profileicon.jpg" alt="Logo" class="profileicon">
			    <h1 class="nombre-pagina">
			    </h1>
		    </a>
        </div>
    </header>



  <main class="acerca-container">
    <h1>Acerca de FlashCode</h1>
    <h2><?= $mision['vchtitulo'] ?></h2>
    <p><?=  $mision['vchcontenido'] ?></p>

    <h2><?= $vision['vchtitulo'] ?></h2>
    <p><?=  $vision['vchcontenido'] ?></p>

    <h2>Valores</h2>
    <ul>
      <li><strong>Innovación:</strong> Buscamos constantemente mejorar y adaptar nuestras soluciones a las necesidades reales de los usuarios.</li>
      <li><strong>Compromiso:</strong> Trabajamos con responsabilidad y dedicación para garantizar un servicio confiable.</li>
      <li><strong>Transparencia:</strong> Fomentamos la confianza a través de la claridad y honestidad en nuestros procesos.</li>
      <li><strong>Colaboración:</strong> Promovemos el trabajo en equipo y la comunicación efectiva entre usuarios y desarrolladores.</li>
      <li><strong>Excelencia:</strong> Nos esforzamos por ofrecer siempre un producto funcional, estable y de alta calidad.</li>
    </ul>
  </main>
  <footer>
    <div class="linksFooter">
      <a href="AcercaDe.php">
        <h3>Acerca de</h3>
      </a>
      <a href="quienessomos.html">
        <h3>Quiénes somos</h3>
      </a>
      <a href="contacto.html">
        <h3>Contacto</h3>
      </a>
      <a href="ubicacion.html">
        <h3>Ubicación</h3>
      </a>
  </div>
  </footer>
</body>
</html>

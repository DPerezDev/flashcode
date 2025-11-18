<?php session_start();?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doble L</title>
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
            
            <div class="user-menu">
                <img src="/img/profileicon.jpg" alt="Logo" class="profileicon">

                <div class="menu">
                    <?php if(isset($_SESSION['usuario_id'])): ?>
                        <a href="perfil.php">Mi cuenta</a>
                    <?php else: ?>
                        <a href="login.html">Iniciar sesión</a>
                        <a href="signup.html">Registrarse</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <div class="hero-div">
            <div class="hero">
                <div class="textohero">
                    <h1>iPhone 16 por menos de $10,000</h1>
                    <h3>Sólo en Comercializadora Doble L</h3>
                </div>
                <form action="compraProducto.html" method="POST">
                    <input type="hidden" name="producto_id" value="123">
                    <button type="submit" class="comprar">Comprar</button>
                </form>
            </div>
        </div>
        <div>
            <h2 class="featured-text">Productos destacados</h2>
        </div>
        <div class="contenedor-productos">
            <div class="galeria-productos">
                <div class="producto">
                    <img src="/img/iphone16.jpg" alt="producto" class="imagenproducto">
                    <div class="recuadro">
                        <div class="producto-detalle">
                            <div class="texto-producto">
                                <h2>iPhone 16</h2>
                                <h3>256 GB</h3>
                            </div>
                            <a href="iphone16.html">

                                <form action="compraProducto.html" method="POST">
                                    <input type="hidden" name="producto_id" value="123">
                                    <button type="submit" class="comprarproducto">Comprar</button>
                                </form>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="producto">
                    <img src="/img/iphone16.jpg" alt="producto" class="imagenproducto">
                    <div class="recuadro">
                        <div class="producto-detalle">
                            <div class="texto-producto">
                                <h2>iPhone 16</h2>
                                <h3>256 GB</h3>
                            </div>
                            <a href="iphone16.html">
                                <form action="compraProducto.html" method="POST">
                                    <input type="hidden" name="producto_id" value="123">
                                    <button type="submit" class="comprarproducto">Comprar</button>
                                </form>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="producto">
                    <img src="/img/iphone16.jpg" alt="producto" class="imagenproducto">
                    <div class="recuadro">
                        <div class="producto-detalle">
                            <div class="texto-producto">
                                <h2>iPhone 16</h2>
                                <h3>256 GB</h3>
                            </div>
                            <a href="iphone16.html">
                                <form action="compraProducto.html" method="POST">
                                    <input type="hidden" name="producto_id" value="123">
                                    <button type="submit" class="comprarproducto">Comprar</button>
                                </form>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="producto">
                    <img src="/img/iphone16.jpg" alt="producto" class="imagenproducto">
                    <div class="recuadro">
                        <div class="producto-detalle">
                            <div class="texto-producto">
                                <h2>iPhone 16</h2>
                                <h3>256 GB</h3>
                            </div>
                            <a href="iphone16.html">
                                <form action="compraProducto.html" method="POST">
                                    <input type="hidden" name="producto_id" value="123">
                                    <button type="submit" class="comprarproducto">Comprar</button>
                                </form>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="producto">
                    <img src="/img/iphone16.jpg" alt="producto" class="imagenproducto">
                    <div class="recuadro">
                        <div class="producto-detalle">
                            <div class="texto-producto">
                                <h2>iPhone 16</h2>
                                <h3>256 GB</h3>
                            </div>
                            <a href="iphone16.html">
                                <form action="compraProducto.html" method="POST">
                                    <input type="hidden" name="producto_id" value="123">
                                    <button type="submit" class="comprarproducto">Comprar</button>
                                </form>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer>
            <div class="linksFooter">
                <a href="AcercaDe.php">
                    <h3>Acerca de</h3>
                </a>
                <a href="quienessomos.php">
                    <h3>Quiénes somos</h3>
                </a>
                <a href="contacto.php">
                    <h3>Contacto</h3>
                </a>
                <a href="ubicacion.php">
                    <h3>Ubicación</h3>
                </a>
            </div>
        </footer>
</body>
</html>
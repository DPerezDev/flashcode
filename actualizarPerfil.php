<?php
session_start();
include "conexion.php";

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$correo = $_SESSION['usuario_id'];

// Obtener datos actuales del usuario (la contraseña que obtendrás aquí ya debe ser el hash)
$stmt = $conn->prepare("SELECT vchnombre, vchapellido, vchcorreo, vchpassword FROM tblusuario WHERE vchcorreo = ?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$stmt->bind_result($nombre, $apellido, $correoUsuario, $contrasenaHashActual);
$stmt->fetch();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Tomar valores del formulario (puedes añadir más sanitización si quieres)
    $nuevoNombre = trim($_POST['vchnombre']);
    $nuevoApellido = trim($_POST['vchapellido']);
    $nuevoCorreo = trim($_POST['vchcorreo']);
    $nuevaContra = $_POST['vchpassword']; // si está vacío -> no cambia

   
    if (empty($nuevaContra)) 
        {
        $passwordParaGuardar = $contrasenaHashActual;
    } 
    else 
    {
        
        $passwordParaGuardar = password_hash($nuevaContra, PASSWORD_DEFAULT);
    }

    
    $stmtUpdate = $conn->prepare("UPDATE tblusuario SET vchnombre = ?, vchapellido = ?, vchcorreo = ?, vchpassword = ? WHERE vchcorreo = ?");
    $stmtUpdate->bind_param("sssss", $nuevoNombre, $nuevoApellido, $nuevoCorreo, $passwordParaGuardar, $correo);

    if ($stmtUpdate->execute()) {
       
        $_SESSION['usuario_id'] = $nuevoCorreo;
        echo "<script>alert(' Datos actualizados correctamente'); window.location='perfil.php';</script>";
        exit;
    } else {
        echo "<script>alert(' Error al actualizar los datos');</script>";
    }
    $stmtUpdate->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Perfil - Doble L</title>
    <link rel="stylesheet" href="home.css">
    <style>
        /* (mantengo tus estilos tal cual) */
        main {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 80px 20px;
            background-color: #f5f5f5;
            min-height: 80vh;
        }
        .perfil-container { display: flex; background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 80%; max-width: 1000px; overflow: hidden; }
        .perfil-menu { width: 30%; background-color: #0b7285; color: white; padding: 30px 20px; }
        .perfil-menu h2 { font-size: 22px; margin-bottom: 15px; text-align: center; }
        .perfil-menu p { font-size: 15px; text-align: center; margin-bottom: 25px; opacity: 0.9; }
        .perfil-menu a { display: block; color: white; text-decoration: none; background-color: rgba(255,255,255,0.15); margin: 8px 0; padding: 10px; border-radius: 6px; text-align: center; }
        .perfil-info { width: 70%; padding: 40px; }
        h3 { color: #0b7285; font-size: 22px; margin-bottom: 20px; }
        label { display: block; font-weight: bold; margin-top: 10px; color: #333; }
        input { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; }
        .botones { margin-top: 25px; display: flex; gap: 15px; }
        .btn { padding: 10px 20px; border: none; border-radius: 8px; color: white; cursor: pointer; font-size: 15px; }
        .btn-guardar { background-color: #0b7285; } .btn-guardar:hover { background-color: #095d6a; }
        .btn-cancelar { background-color: #e55353; } .btn-cancelar:hover { background-color: #c43c3c; }
        footer { width: 100%; height: fit-content; background-color: #8A2BE2; padding-top: 20px; padding-bottom: 20px; }
        .linksFooter { display: flex; flex-wrap: wrap; row-gap: 20px; column-gap: 20px; align-items: center; justify-content: center; }
        .linksFooter a { text-decoration: none; color: #ffffff; font-size: 18px; font-weight: 600; }
        .linksFooter a h3 { color: #ffffff; margin: 0; font-size: 18px; font-family: SF; font-weight: 600; }
    </style>
</head>
<body>
    <header>
        <div class="contenedor-header">
            <a href="home.php">
                <img src="/img/whitelogo.png" alt="Logo" class="logo">
            </a>
            <nav>
                <a href="home.php" class="nav-link">Inicio</a>
                <a href="celulares.html" class="nav-link">Celulares</a>
                <a href="Accesorios.html" class="nav-link">Accesorios</a>
                <a href="Electrodomesticos.html" class="nav-link">Electrodomésticos</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="perfil-container">
            <div class="perfil-menu">
                <h2>Mi cuenta</h2>
                <p><?= htmlspecialchars($nombre) . " " . htmlspecialchars($apellido) ?><br><?= htmlspecialchars($correoUsuario) ?></p>
                <a href="perfil.php">Mis datos</a>
                <a href="actualizarPerfil.php">Editar información</a>
                <a href="cerrar_sesion.php">Cerrar sesión</a>
            </div>

            <div class="perfil-info">
                <h3>Editar información</h3>
                <form method="POST">
                    <label>Nombre:</label>
                    <input type="text" name="vchnombre" value="<?= htmlspecialchars($nombre) ?>" required>

                    <label>Apellido:</label>
                    <input type="text" name="vchapellido" value="<?= htmlspecialchars($apellido) ?>" required>

                    <label>Correo:</label>
                    <input type="email" name="vchcorreo" value="<?= htmlspecialchars($correoUsuario) ?>" required>

                    <label>Contraseña (dejar vacío si no la cambias):</label>
                    <input type="password" name="vchpassword" placeholder="••••••••">

                    <div class="botones">
                        <button type="submit" class="btn btn-guardar">Guardar cambios</button>
                        <button type="button" class="btn btn-cancelar" onclick="window.location.href='perfil.php'">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <footer>
        <div class="linksFooter">
            <a href="AcercaDe.html"><h3>Acerca de</h3></a>
            <a href="quienessomos.html"><h3>Quiénes somos</h3></a>
            <a href="contacto.html"><h3>Contacto</h3></a>
            <a href="ubicacion.html"><h3>Ubicación</h3></a>
        </div>
    </footer>
</body>
</html>

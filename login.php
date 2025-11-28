<?php
include "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    

    $correo = $_POST['user'];
    $contrasena = $_POST['password'];

    if (empty($correo) || empty($contrasena)) {  
        echo "<script>
                alert('Por favor, complete todos los campos.');
                window.location.href='login.html'; 
              </script>";
        exit;
    }

   
    $stmt = $conn->prepare("SELECT vchpassword, vchRol FROM tblusuario WHERE vchcorreo = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) 
    {
        $stmt->bind_result($hashed_password, $rol);
        $stmt->fetch();

        if (password_verify($contrasena, $hashed_password)) 
        {
            session_start();
            $_SESSION['usuario_id'] = $correo;

            if ($rol === 'Administrador') 
            {
                echo "<script>
                        window.location.href='menuAdministrador.php'; 
                </script>";
            } else {
                echo "<script>
                        window.location.href='index.php'; 
                </script>";
            }
            exit;

        } else {
            echo "<script>
                    alert('Contraseña inválida.');
                    window.location.href='login.html'; 
            </script>";
            exit;
        }
    } else {
        echo "<script>
                alert('No se encontró ningún usuario con ese correo.');
                window.location.href='login.html';
        </script>";
    }

    $stmt->close();
    $conn->close();

} else {
    echo "<script> alert('Método de solicitud no válido.'); </script>";
}
?>

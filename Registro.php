<?php

    include "conexion.php";
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") 
    {
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $correo = $_POST['email'];
        $contrasena = $_POST['password'];

       
        if (empty($nombre) || empty($apellido)  || empty($correo) || empty($contrasena)) {
            die("Por favor, complete todos los campos.");
        }
   
        $stmt = $conn->prepare("INSERT INTO tblusuario (vchnombre, vchapellido, vchcorreo, vchpassword) VALUES (?, ?, ?, ?)");

        $hash = password_hash($contrasena, PASSWORD_BCRYPT);
        $stmt->bind_param("ssss", $nombre, $apellido, $correo, $hash);

        if ($stmt->execute()) 
        {
            session_start();
            $_SESSION['usuario_id'] = $correo;
            echo "<script>window.location.href='home.php'; </script>";

        } else {
            
            echo "Error en el registro: " . $stmt->error;
        }

        $stmt->close();
        $conn->close();

    } else 
    {
        echo "Método de solicitud no válido.";
    }
   
?>
<?php
    $host = "localhost";
    $user = "root";
    $pass = "";             
    $bd = "sistemaventas";
    $port = 3307;

    $conn = new mysqli($host, $user, $pass, $bd, $port);

    if ($conn->connect_error) {
        die("La conexión falló: " . $conn->connect_error);
        
    }
   
?>
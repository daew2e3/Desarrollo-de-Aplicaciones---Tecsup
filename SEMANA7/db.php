<?php
$host     = "localhost";
$usuario  = "root";
$password = "";
$base     = "biblioteca_tecsup";

$conn = new mysqli($host, $usuario, $password, $base);

if ($conn->connect_error) {
    die("Error de conexion: " . $conn->connect_error);
}
?>
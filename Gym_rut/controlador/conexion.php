<?php
$servidor = "localhost";
$usuario = "root";        // usuario de MySQL
$password = "";           // contraseña (vacía en XAMPP por defecto)
$bd = "gymrut2";            // NOMBRE DE TU BASE DE DATOS

$conexion = new mysqli($servidor, $usuario, $password, $bd);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>
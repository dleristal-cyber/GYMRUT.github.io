<?php
require_once "conexion.php";

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);

$sql = $conexion->prepare("INSERT INTO usuarios (nombre, correo, contrasena) VALUES (?, ?, ?)");
$sql->bind_param("sss", $nombre, $correo, $contrasena);

if ($sql->execute()) {
    header("Location: login.php?ok=1");
} else {
    echo "Error: " . $conexion->error;
}
?>

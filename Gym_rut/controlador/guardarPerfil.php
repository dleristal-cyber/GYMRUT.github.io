<?php
session_start();
include("conexion.php");

if(!isset($_SESSION['id'])) {
    echo "No hay sesión activa";
    exit();
}

$idUsuario = $_SESSION['id'];
$nombre = $_POST['nombre'] ?? '';
$peso = $_POST['peso'] ?? '';
$altura = $_POST['altura'] ?? '';
$objetivo = $_POST['objetivo'] ?? '';

// Manejo de foto
$fotoNombre = '';
if(isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
    $foto = $_FILES['foto'];
    $ext = pathinfo($foto['name'], PATHINFO_EXTENSION);
    $fotoNombre = "perfil_{$idUsuario}.".$ext;
    move_uploaded_file($foto['tmp_name'], "../imagenes/".$fotoNombre);
} else {
    // Mantener la foto anterior
    $sql = "SELECT foto FROM usuarios WHERE id=?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $idUsuario);
    $stmt->execute();
    $fotoNombre = $stmt->get_result()->fetch_assoc()['foto'];
}

// Actualizar BD
$sql = "UPDATE usuarios SET nombreCompleto=?, peso=?, altura=?, objetivo=?, foto=? WHERE id=?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("siissi", $nombre, $peso, $altura, $objetivo, $fotoNombre, $idUsuario);

if($stmt->execute()) {
    echo "✅ Datos guardados correctamente";
} else {
    echo "❌ Error al guardar datos: ".$stmt->error;
}
?>

<?php
session_start();
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "admin") {
    header("Location: ../index.html");
    exit();
}

include("../controlador/conexion.php");

$id = $_GET["id"];
$sql = "SELECT * FROM usuario WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["usuario"];
    $correo = $_POST["correo"];
    $rol = $_POST["rol"];

    $update = "UPDATE usuario SET usuario=?, correo=?, rol=? WHERE id=?";
    $stmt = $conexion->prepare($update);
    $stmt->bind_param("sssi", $nombre, $correo, $rol, $id);
    $stmt->execute();

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario - Gym Rut</title>
    <link rel="stylesheet" href="../css/agregar_usuario.css">
</head>
<body>

<header>
    <h1>Editar usuario</h1>
</header>

<main>
    <form method="POST" class="form-admin">
        <input type="text" name="usuario" value="<?= $usuario["usuario"] ?>" placeholder="Usuario" required>
        <input type="email" name="correo" value="<?= $usuario["correo"] ?>" placeholder="Correo" required>

        <select name="rol">
            <option value="usuario" <?= $usuario["rol"]=="usuario"?"selected":"" ?>>Usuario</option>
            <option value="admin" <?= $usuario["rol"]=="admin"?"selected":"" ?>>Administrador</option>
        </select>

        <button type="submit">Guardar cambios</button>
    </form>
</main>

<footer>
    <a class="btn" href="dashboard.php">⬅️ Volver al Panel</a>
</footer>

</body>
</html>

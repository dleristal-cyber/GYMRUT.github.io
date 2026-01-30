<?php
session_start();
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "admin") {
    header("Location: ../index.html");
    exit();
}

include("../controlador/conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST["usuario"];
    $correo = $_POST["correo"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $rol = $_POST["rol"];

    $sql = "INSERT INTO usuario (usuario, correo, password, rol) VALUES (?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ssss", $usuario, $correo, $password, $rol);
    $stmt->execute();

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Usuario - Gym Rut</title>
    <link rel="stylesheet" href="../css/agregar_usuario.css">
</head>
<body>

<header>
    <h1>Agregar nuevo usuario</h1>
</header>

<main>
    <form method="POST" class="form-admin">
        <input type="text" name="usuario" placeholder="Usuario" required>
        <input type="email" name="correo" placeholder="Correo" required>
        <input type="password" name="password" id="password" placeholder="Contraseña" required>

        <input type="checkbox" id="mostrarPassword" onclick="mostrarContrasena()">
        <label for="mostrarPassword">Mostrar contraseña</label>

        <select name="rol">
            <option value="usuario">Usuario</option>
            <option value="admin">Administrador</option>
        </select>

        <button type="submit">Agregar</button>
    </form>
</main>

<footer>
    <a class="btn" href="dashboard.php">⬅️ Volver al Panel</a>
</footer>

<script>
function mostrarContrasena() {
    const input = document.getElementById("password");
    input.type = input.type === "password" ? "text" : "password";
}
</script>

</body>
</html>

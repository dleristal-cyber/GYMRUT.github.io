<?php
session_start();
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "admin") {
    header("Location: ../index.html");
    exit();
}

include("../controlador/conexion.php");

$sql = "SELECT id, usuario, correo, rol FROM usuario";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Administrador - Gym Rut</title>
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>

<header>
    <h1>Panel de Administrador</h1>
    <p>Bienvenido, <strong><?= $_SESSION["usuario"] ?></strong></p>
    <a class="btn" href="agregar_usuario.php">➕ Agregar usuario</a>
</header>

<main>
    <table class="tabla-usuarios">
        <tr>
            <th>ID</th>
            <th>Usuario</th>
            <th>Correo</th>
            <th>Rol</th>
            <th>Acciones</th>
        </tr>

        <?php while ($fila = $resultado->fetch_assoc()) { ?>
        <tr>
            <td><?= $fila["id"] ?></td>
            <td><?= $fila["usuario"] ?></td>
            <td><?= $fila["correo"] ?></td>
            <td><?= $fila["rol"] ?></td>
            <td>
                <a class="btn btn-editar" href="editar_usuario.php?id=<?= $fila["id"] ?>">✏️ Editar</a>
                <a class="btn btn-eliminar" href="eliminar_usuario.php?id=<?= $fila["id"] ?>"
                   onclick="return confirm('¿Seguro que deseas eliminar este usuario?');">❌ Eliminar</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</main>

<footer>
    <a class="btn" href="../index.html">🚪 Cerrar sesión</a>
</footer>

</body>
</html>

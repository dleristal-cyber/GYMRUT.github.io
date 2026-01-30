<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html"); // o index.html si ahí tienes el login
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Rut - Página principal</title>
    <link rel="stylesheet" href="css/paginadeinicio.css">
</head>
<body>

    <header>
        <h1>Bienvenido a Gym Rut</h1>
    </header>

    <main>
        <img src="imagenes/img1.avif" alt="Imagen de bienvenida a Gym Rut" class="responsive">
        <p id="mensaje-bienvenida">Has iniciado sesión correctamente.</p>

        <nav>
            <ul>
                <li><a href="perfil.html">Perfil del Usuario</a></li>
                <li><a href="progreso.php">Progreso físico</a></li>
                <li><a href="rutinas.php">Rutinas</a></li>
                <li><a href="nutricion.php">Guías de nutrición</a></li>
                <li><a href="notificaciones.php">Notificaciones</a></li>
            </ul>
        </nav>

        <section>
            <h2>Inicio</h2>
            <p>
                Gym Rut es tu asistente personal de entrenamiento. Aquí podrás registrar tus rutinas, 
                seguir tu progreso y mantenerte motivado en tu camino hacia una vida más saludable.
            </p>
        </section>

        <a href="controlador/logout.php">🚪 Cerrar sesión</a>

    </main>

    <footer>
        <p>&copy; 2025 Gym Rut. Todos los derechos reservados.</p>
        <p id="salida2" style="font-weight: bold; margin-top: 10px;"></p>
    </footer>

    
</body>

</html>

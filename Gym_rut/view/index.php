<?php
session_start();

// Evitar cache en el navegador
header("Expires: Tue, 01 Jan 2000 00:00:00 GMT");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Verificar sesión
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}
?>


include("conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST["usuario"];
    $contrasena = $_POST["contrasena"];

    $sql = "SELECT * FROM usuarios WHERE correoElectronico = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $fila = $resultado->fetch_assoc();

        if (password_verify($contrasena, $fila["contraseña"])) {
            $_SESSION["usuario"] = $fila["nombreDeUsuario"];
            header("Location: paginadeinicio.php");
            exit();
        } else {
            $mensaje = "❌ Contraseña incorrecta.";
        }
    } else {
        $mensaje = "❌ El usuario no existe.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Inicio - Gym Rut</title>
   <link rel="stylesheet" href="css/style.css">
</head>

<body>
   <div class="login-container">
       <h2>Inicio de sesión</h2>
       <img src="imagenes/logo1.png" alt="Gym Rut" class="responsive">

       <?php if ($mensaje != ""): ?>
           <p style="color:red; text-align:center;"><?php echo $mensaje; ?></p>
       <?php endif; ?>

       <form method="POST" action="">
           <label for="usuario">Correo electrónico</label>
           <input type="email" id="usuario" name="usuario" required placeholder="ejemplo@gmail.com">

           <label for="contrasena">Contraseña</label>
           <input type="password" id="contrasena" name="contrasena" required placeholder="********">

           <button type="submit">Ingresar</button>
       </form>

       <div class="register-link">
           ¿No tienes cuenta? <a href="registro.html">Crear cuenta</a>
       </div>
   </div>
   
</body>
</html>

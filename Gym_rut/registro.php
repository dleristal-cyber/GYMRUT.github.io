<?php
include("conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"]);
    $usuario = trim($_POST["usuario"]);
    $correo = trim($_POST["correo"]);
    $password = $_POST["password"];
    $confirmar = $_POST["confirmar"];
    $nacimiento = $_POST["nacimiento"];

    // Validar contraseñas
    if ($password !== $confirmar) {
        $mensaje = "Las contraseñas no coinciden.";
    } else {

        // Verificar correo duplicado
        $consultaCorreo = $conexion->prepare("SELECT id FROM usuarios WHERE correo = ?");
        $consultaCorreo->bind_param("s", $correo);
        $consultaCorreo->execute();
        $consultaCorreo->store_result();

        if ($consultaCorreo->num_rows > 0) {
            $mensaje = "El correo ya está registrado.";
        } else {

            // Verificar nombre de usuario duplicado
            $consultaUsuario = $conexion->prepare("SELECT id FROM usuarios WHERE nombreUsuario = ?");
            $consultaUsuario->bind_param("s", $usuario);
            $consultaUsuario->execute();
            $consultaUsuario->store_result();

            if ($consultaUsuario->num_rows > 0) {
                $mensaje = "El nombre de usuario ya existe.";
            } else {

                // Hash de la contraseña
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                // Subir foto (si existe)
                $nombreFoto = "default.png";

                if (!empty($_FILES["foto"]["name"])) {
                    $nombreFoto = time() . "_" . basename($_FILES["foto"]["name"]);
                    $rutaDestino = "uploads/" . $nombreFoto;
                    move_uploaded_file($_FILES["foto"]["tmp_name"], $rutaDestino);
                }

                // Insertar datos
                $stmt = $conexion->prepare("
                    INSERT INTO usuarios 
                    (nombreCompleto, nombreUsuario, correo, contrasena, fechaNacimiento, foto)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");

                $stmt->bind_param("ssssss",
                    $nombre,
                    $usuario,
                    $correo,
                    $passwordHash,
                    $nacimiento,
                    $nombreFoto
                );

                if ($stmt->execute()) {
                    header("Location: index.html");
                    exit;
                } else {
                    $mensaje = "Error al registrar: " . $conexion->error;
                }

                $stmt->close();
            }
        }
    }
}
?>

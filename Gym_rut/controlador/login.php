<?php

include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $correo = $_POST["usuario"];
    $contrasena = $_POST["password"];

    // Consulta
    $sql = "SELECT * FROM usuario WHERE correo = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows == 1) {
        $fila = $resultado->fetch_assoc();

        // Verificar contraseña
        if (password_verify($contrasena, $fila["password"])) {

            session_start();
            $_SESSION["usuario"] = $fila["usuario"];
            $_SESSION["rol"] = $fila["rol"];

            // REDIRECCIÓN SEGÚN ROL
            // REDIRECCIÓN SEGÚN ROL
if ($fila["rol"] === "admin") {
    header("Location: /Gym_rut/admin/dashboard.php");
} else {
    header("Location: /Gym_rut/paginadeinicio.php");
}
exit();

            

        } else {
            header ("Location: /Gym_rut/index.html?=Contraseña incorrecta");
        exit ();
            //echo "❌ Contraseña incorrecta";
        }
    } else {
        header ("Location: /Gym_rut/index.html?=Usuario no encontrado");
        exit ();
        //echo "❌ Usuario no encontrado";
    }
}
?>

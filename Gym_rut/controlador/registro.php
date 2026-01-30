<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $usuario   = $_POST["usuario"]   ?? "";
    $correo    = $_POST["correo"]    ?? "";
    $password  = $_POST["password"]  ?? "";
    $confirmar = $_POST["confirmar"] ?? "";
    $rol       = $_POST["rol"]       ?? "usuario"; // 👈 CLAVE

    if (empty($usuario) || empty($correo) || empty($password)) {
        header("Location: /Gym_rut/registro.html?error=campos");
        exit();
    }

    if ($password !== $confirmar) {
        header("Location: /Gym_rut/registro.html?error=contraseña");
        exit();
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // 👇 AHORA SE INSERTA EL ROL
    $sql = "INSERT INTO usuario (usuario, correo, password, rol)
            VALUES (?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ssss", $usuario, $correo, $passwordHash, $rol);

    if ($stmt->execute()) {
        header("Location: /Gym_rut/index.html?registro=ok");
        exit();
    } else {
        header("Location: /Gym_rut/registro.html?error=db");
        exit();
    }
}
?>

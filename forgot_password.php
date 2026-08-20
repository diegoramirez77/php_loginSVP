<?php
session_start();
require_once "database.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $cedula = trim($_POST['cedula']);

    if (empty($cedula)) {
        $mensaje = "Error: Ingrese su número de cédula.";
    } else {
        $query = "SELECT cedula FROM usuario WHERE cedula = ?";
        $stmt  = $conn->prepare($query);
        $stmt->bind_param("s", $cedula);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows === 1) {
            $token = bin2hex(random_bytes(32));
            $expiracion = date("Y-m-d H:i:s", strtotime("+1 hour"));

            $query_token = "INSERT INTO recuperacion_password (cedula, token, expiracion) VALUES (?, ?, ?)";
            $stmt_token  = $conn->prepare($query_token);
            $stmt_token->bind_param("sss", $cedula, $token, $expiracion);
            $stmt_token->execute();
            $stmt_token->close();

            // En un entorno de producción se envía por email.
            // Para la prueba local generamos el enlace directo:
            $enlace = "reset_password.php?token=" . $token;
            $mensaje = "Enlace generado. <a href='$enlace'>Haga clic aquí para cambiar su contraseña</a>.";
        } else {
            $mensaje = "Error: La cédula ingresada no está registrada.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuperar Contraseña | SVP</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>
<div class="contenedor-login">
    <div class="login-box">
        <img src="assets/img/logo.png" alt="Logo Empresa" class="logo-login">
        <h1>Recuperar Contraseña</h1>
        <p>Ingrese su cédula para generar el enlace de cambio de contraseña.</p>

        <?php if (!empty($mensaje)): ?>
            <p style="font-weight: bold; margin-bottom: 15px; font-size: 14px; color: #005FA3;">
                <?php echo $mensaje; ?>
            </p>
        <?php endif; ?>

        <form action="forgot_password.php" method="POST">
            <label for="cedula">Cédula</label>
            <input type="text" id="cedula" name="cedula" placeholder="Ingrese su cédula" required>
            <button type="submit">Generar Enlace</button>
        </form>

        <a class="volver" href="login.php">← Volver al inicio de sesión</a>
    </div>
</div>
</body>
</html>
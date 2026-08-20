<?php
session_start();
require_once "database.php";

$mensaje = "";
$token = $_GET['token'] ?? $_POST['token'] ?? '';

if (empty($token)) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $password           = $_POST['password'];
    $confirmar_password = $_POST['confirmar_password'];

    if (empty($password) || empty($confirmar_password)) {
        $mensaje = "Error: Complete todos los campos.";
    } elseif ($password !== $confirmar_password) {
        $mensaje = "Error: Las contraseñas no coinciden.";
    } else {
        $query = "SELECT cedula FROM recuperacion_password WHERE token = ? AND expiracion > NOW()";
        $stmt  = $conn->prepare($query);
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows === 1) {
            $datos = $resultado->fetch_assoc();
            $cedula = $datos['cedula'];
            $password_hash = password_hash($password, PASSWORD_BCRYPT);

            // Actualizar la contraseña en usuario
            $query_upd = "UPDATE usuario SET password = ? WHERE cedula = ?";
            $stmt_upd  = $conn->prepare($query_upd);
            $stmt_upd->bind_param("ss", $password_hash, $cedula);
            $stmt_upd->execute();
            $stmt_upd->close();

            // Eliminar el token usado
            $query_del = "DELETE FROM recuperacion_password WHERE token = ?";
            $stmt_del  = $conn->prepare($query_del);
            $stmt_del->bind_param("s", $token);
            $stmt_del->execute();
            $stmt_del->close();

            $mensaje = "Contraseña actualizada exitosamente. <a href='login.php'>Iniciar sesión</a>";
        } else {
            $mensaje = "Error: El enlace es inválido o ha expirado.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Contraseña | SVP</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>
<div class="contenedor-login">
    <div class="login-box">
        <img src="assets/img/logo.png" alt="Logo Empresa" class="logo-login">
        <h1>Restablecer Contraseña</h1>

        <?php if (!empty($mensaje)): ?>
            <p style="font-weight: bold; margin-bottom: 15px; font-size: 14px; color: #005FA3;">
                <?php echo $mensaje; ?>
            </p>
        <?php endif; ?>

        <form action="reset_password.php" method="POST">
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

            <label for="password">Nueva Contraseña</label>
            <input type="password" id="password" name="password" placeholder="Ingrese nueva contraseña" required>

            <label for="confirmar_password">Confirmar Contraseña</label>
            <input type="password" id="confirmar_password" name="confirmar_password" placeholder="Repita la contraseña" required>

            <button type="submit">Cambiar Contraseña</button>
        </form>
    </div>
</div>
</body>
</html>
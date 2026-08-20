<?php
// ==============================================================================
// INICIO DE SESIÓN (AUTENTICACIÓN) - PROYECTO SVP
// ==============================================================================

session_start();
require_once "database.php";

$mensaje = "";

// Verificar si el formulario fue enviado por el método POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Capturar y desinfectar la cédula y contraseña
    $cedula   = trim($_POST['cedula']);
    $password = $_POST['password'];

    // Validar que los campos no estén vacíos
    if (empty($cedula) || empty($password)) {
        $mensaje = "Error: Por favor complete todos los campos.";
    } else {
        // Consultar el usuario en la tabla usuario por su cédula
        $query = "SELECT cedula, nombre, cargo, password FROM usuario WHERE cedula = ?";
        $stmt  = $conn->prepare($query);
        $stmt->bind_param("s", $cedula);
        $stmt->execute();
        $resultado = $stmt->get_result();

        // Verificar si existe el usuario
        if ($resultado->num_rows === 1) {
            $usuario = $resultado->fetch_assoc();

            // Validar la contraseña encriptada con password_verify
            if (password_verify($password, $usuario['password'])) {
                // Autenticación satisfactoria: creamos la sesión
                $_SESSION['usuario_cedula'] = $usuario['cedula'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];
                $_SESSION['usuario_cargo']  = $usuario['cargo'];

                // Redireccionar al panel principal
                header("Location: index.php");
                exit();
            } else {
                $mensaje = "Error en la autenticación. Contraseña incorrecta.";
            }
        } else {
            $mensaje = "Error en la autenticación. La cédula ingresada no existe.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión | SVP</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>

<div class="contenedor-login">
    <div class="login-box">

        <!-- Logo de la empresa -->
        <img src="assets/img/logo.png" alt="Logo Empresa" class="logo-login">

        <h1>Bienvenido</h1>
        <h2>Sistema de Visualización para Producción</h2>

            <p>Ingrese sus credenciales para acceder al sistema.</p>

        <!-- Mensaje de error o confirmación -->
        <?php if (!empty($mensaje)): ?>
            <p style="color: #D32F2F; font-weight: bold; margin-bottom: 15px; font-size: 14px;">
                <?php echo $mensaje; ?>
            </p>
        <?php endif; ?>

        <form action="login.php" method="POST">

            <label for="cedula">Cédula (Usuario)</label>
            <input 
                type="text" 
                id="cedula" 
                name="cedula" 
                placeholder="Ingrese su cédula" 
                required>

            <label for="password">Contraseña</label>
            <input 
                type="password" 
                id="password" 
                name="password" 
                placeholder="Ingrese su contraseña" 
                required>

            <div class="recordar">
                <input type="checkbox" id="recordar">
                <label for="recordar" style="margin:0; font-weight:normal;">Recordarme</label>
            </div>

            <button type="submit">Iniciar sesión</button>

        </form>

        <div class="enlaces">
            <a href="forgot_password.php">¿Olvidó su contraseña?</a>
            <a href="signup.php">Crear una cuenta</a>
        </div>

        <a class="volver" href="index.php">← Volver al proyecto</a>

    </div>
</div>

</body>
</html>
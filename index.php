<?php
// ==============================================================================
// PÁGINA PRINCIPAL - PROYECTO SVP
// ==============================================================================

session_start();
require_once "database.php";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio | SVP</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>

<div class="contenedor-login">
    <div class="login-box">

        <h1>Proyecto SVP</h1>
        <h2>Sistema de Visualización para Producción</h2>

        <?php if (isset($_SESSION['usuario_cedula'])): ?>
            <!-- Vista cuando hay sesión activa -->
            <p style="color: #4CAF50; font-weight: bold; margin-top: 15px;">
                ¡Autenticación satisfactoria!
            </p>
            <p>Bienvenido, <strong><?php echo $_SESSION['usuario_nombre']; ?></strong></p>
            <p>Cargo: <strong><?php echo $_SESSION['usuario_cargo']; ?></strong></p>

            <a href="logout.php" class="boton-login" style="background: #D32F2F;">Cerrar Sesión</a>

        <?php else: ?>
            <!-- Vista cuando no hay sesión activa -->
            <p>Por favor seleccione una opción para acceder al sistema:</p>

            <div class="enlaces">
                <a href="login.php" class="boton-login">Iniciar Sesión</a>
                <a href="signup.php" style="margin-top: 10px;">Crear una cuenta nueva</a>
            </div>
        <?php endif; ?>

    </div>
</div>

</body>
</html>
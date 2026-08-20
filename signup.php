<?php
// ==============================================================================
// REGISTRO DE USUARIOS - PROYECTO SVP
// ==============================================================================

require_once "database.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $cedula            = trim($_POST['cedula']);
    $nombre            = trim($_POST['nombre']);
    $cargo             = trim($_POST['cargo']);
    $password          = $_POST['password'];
    $confirmar_password = $_POST['confirmar_password'];

    if (empty($cedula) || empty($nombre) || empty($cargo) || empty($password) || empty($confirmar_password)) {
        $mensaje = "Error: Todos los campos son obligatorios.";
    } 
    elseif ($password !== $confirmar_password) {
        $mensaje = "Error: Las contraseñas no coinciden.";
    } 
    else {
        $query_check = "SELECT cedula FROM usuario WHERE cedula = ?";
        $stmt_check  = $conn->prepare($query_check);
        $stmt_check->bind_param("s", $cedula);
        $stmt_check->execute();
        $resultado_check = $stmt_check->get_result();

        if ($resultado_check->num_rows > 0) {
            $mensaje = "Error: La cédula ya se encuentra registrada.";
        } else {
            $password_hash = password_hash($password, PASSWORD_BCRYPT);

            $query_insert = "INSERT INTO usuario (cedula, nombre, cargo, password) VALUES (?, ?, ?, ?)";
            $stmt_insert  = $conn->prepare($query_insert);
            $stmt_insert->bind_param("ssss", $cedula, $nombre, $cargo, $password_hash);

            if ($stmt_insert->execute()) {
                $mensaje = "Registro exitoso. Ahora puede iniciar sesión.";
            } else {
                $mensaje = "Error al registrar el usuario: " . $conn->error;
            }

            $stmt_insert->close();
        }

        $stmt_check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - SVP</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Enlace al archivo CSS alojado dentro de la carpeta assets -->
    <link rel="stylesheet" href="assets/css/registro.css">
</head>
<body>

    <div class="contenedor-registro">
        <div class="registro-box">

        <!-- Logo de la empresa -->
            <img src="assets/img/logo.png" alt="Logo Empresa" class="logo-login">
            
            <h1>Proyecto SVP</h1>
            <h2>Crear Cuenta</h2>
            <p>Ingresa tus datos para registrarte en la plataforma</p>

            <?php if (!empty($mensaje)): ?>
                <p style="color: <?php echo (strpos($mensaje, 'exitoso') !== false) ? '#4CAF50' : '#D32F2F'; ?>; font-weight: bold; text-align: center;">
                    <?php echo $mensaje; ?>
                </p>
            <?php endif; ?>

            <form action="signup.php" method="POST">
                <label for="cedula">Cédula:</label>
                <input type="text" id="cedula" name="cedula" placeholder="Ingrese número de cédula" required>

                <label for="nombre">Nombre completo:</label>
                <input type="text" id="nombre" name="nombre" placeholder="Ingrese nombre completo" required>

                <label for="cargo">Cargo:</label>
                <input type="text" id="cargo" name="cargo" placeholder="Ingrese su cargo" required>

                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" placeholder="Cree una contraseña" required>

                <label for="confirmar_password">Confirmar Contraseña:</label>
                <input type="password" id="confirmar_password" name="confirmar_password" placeholder="Repita la contraseña" required>

                <button type="submit">Registrarse</button>
            </form>

            <div class="enlaces">
                <a href="login.php">¿Ya tienes cuenta? Inicia sesión aquí</a>
            </div>
            
            <a href="index.php" class="volver">← Volver al inicio</a>

        </div>
    </div>

</body>
</html>
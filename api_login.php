<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

require_once "database.php";

$data = json_decode(file_get_contents("php://input"), true);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $cedula   = trim($data['cedula'] ?? '');
    $password = $data['password'] ?? '';

    if (empty($cedula) || empty($password)) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Cédula y contraseña requeridas."]);
        exit();
    }

    $query = "SELECT cedula, nombre, cargo, password FROM usuario WHERE cedula = ?";
    $stmt  = $conn->prepare($query);
    $stmt->bind_param("s", $cedula);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();
        if (password_verify($password, $usuario['password'])) {
            http_response_code(200);
            echo json_encode([
                "status" => "success",
                "message" => "Autenticación satisfactoria.",
                "data" => [
                    "cedula" => $usuario['cedula'],
                    "nombre" => $usuario['nombre'],
                    "cargo"  => $usuario['cargo']
                ]
            ]);
        } else {
            http_response_code(401);
            echo json_encode(["status" => "error", "message" => "Contraseña incorrecta."]);
        }
    } else {
        http_response_code(404);
        echo json_encode(["status" => "error", "message" => "El usuario no existe."]);
    }
}
?>
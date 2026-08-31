<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

require_once "database.php";

$data = json_decode(file_get_contents("php://input"), true);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $cedula   = trim($data['cedula'] ?? '');
    $nombre   = trim($data['nombre'] ?? '');
    $cargo    = trim($data['cargo'] ?? '');
    $password = $data['password'] ?? '';

    if (empty($cedula) || empty($nombre) || empty($cargo) || empty($password)) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Todos los campos son obligatorios."]);
        exit();
    }

    // Verificar si la cédula existe
    $checkQuery = "SELECT cedula FROM usuario WHERE cedula = ?";
    $stmtCheck  = $conn->prepare($checkQuery);
    $stmtCheck->bind_param("s", $cedula);
    $stmtCheck->execute();
    if ($stmtCheck->get_result()->num_rows > 0) {
        http_response_code(409);
        echo json_encode(["status" => "error", "message" => "La cédula ya se encuentra registrada."]);
        exit();
    }

    $passwordHash = password_hash($password, PASSWORD_BCRYPT);
    $query = "INSERT INTO usuario (cedula, nombre, cargo, password) VALUES (?, ?, ?, ?)";
    $stmt  = $conn->prepare($query);
    $stmt->bind_param("ssss", $cedula, $nombre, $cargo, $passwordHash);

    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(["status" => "success", "message" => "Usuario registrado exitosamente."]);
    } else {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Error al registrar el usuario."]);
    }
}
?>
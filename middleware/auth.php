<?php
require_once __DIR__ . '/../config/jwt.php';

function authenticate() {
    $headers = getallheaders();
    $auth = $headers['Authorization'] ?? '';
    
    if (!$auth || !str_starts_with($auth, 'Bearer ')) {
        http_response_code(401);
        echo json_encode(["error" => "Token não fornecido"]);
        exit();
    }

    $token = substr($auth, 7);
    $data = JWT::verify($token);

    if (!$data) {
        http_response_code(401);
        echo json_encode(["error" => "Token inválido ou expirado"]);
        exit();
    }

    return $data;
}

function authenticateAdmin() {
    $user = authenticate();
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(["error" => "Acesso negado"]);
        exit();
    }
    return $user;
}
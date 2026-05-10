<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../config/jwt.php';

class AuthController {
    private $user;

    public function __construct() {
        $this->user = new User();
    }

    public function register($data) {
        if (empty($data['name']) || empty($data['email']) || empty($data['password'])) {
            http_response_code(400);
            return ["error" => "Todos os campos são obrigatórios"];
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            return ["error" => "Email inválido"];
        }

        if (strlen($data['password']) < 6) {
            http_response_code(400);
            return ["error" => "A senha deve ter pelo menos 6 caracteres"];
        }

        if ($this->user->findByEmail($data['email'])) {
            http_response_code(409);
            return ["error" => "Email já registado"];
        }

        $this->user->create($data['name'], $data['email'], $data['password']);
        return ["message" => "Utilizador registado com sucesso"];
    }

    public function login($data) {
        if (empty($data['email']) || empty($data['password'])) {
            http_response_code(400);
            return ["error" => "Email e senha são obrigatórios"];
        }

        $user = $this->user->findByEmail($data['email']);
        if (!$user || !password_verify($data['password'], $user['password'])) {
            http_response_code(401);
            return ["error" => "Credenciais inválidas"];
        }

        $token = JWT::generate([
            "id" => $user['id'],
            "email" => $user['email'],
            "role" => $user['role'],
            "name" => $user['name']
        ]);

        return [
            "token" => $token,
            "user" => [
                "id" => $user['id'],
                "name" => $user['name'],
                "email" => $user['email'],
                "role" => $user['role'],
                "language" => $user['language']
            ]
        ];
    }

    public function forgotPassword($data) {
        if (empty($data['email'])) {
            http_response_code(400);
            return ["error" => "Email é obrigatório"];
        }

        $user = $this->user->findByEmail($data['email']);
        if (!$user) {
            return ["message" => "Se o email existir, receberá instruções"];
        }

        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $this->user->saveResetToken($data['email'], $token, $expires);

        return ["message" => "Token gerado com sucesso", "token" => $token];
    }

    public function resetPassword($data) {
        if (empty($data['token']) || empty($data['password'])) {
            http_response_code(400);
            return ["error" => "Token e nova senha são obrigatórios"];
        }

        if (!$this->user->resetPassword($data['token'], $data['password'])) {
            http_response_code(400);
            return ["error" => "Token inválido ou expirado"];
        }

        return ["message" => "Senha alterada com sucesso"];
    }
}
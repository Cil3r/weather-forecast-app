<?php
require_once __DIR__ . '/../models/User.php';

class UserController {
    private $user;

    public function __construct() {
        $this->user = new User();
    }

    public function getProfile($user_id) {
        $user = $this->user->findById($user_id);
        if (!$user) {
            http_response_code(404);
            return ["error" => "Utilizador não encontrado"];
        }
        return $user;
    }

    public function updateLanguage($user_id, $data) {
        if (empty($data['language']) || !in_array($data['language'], ['pt', 'en'])) {
            http_response_code(400);
            return ["error" => "Idioma inválido"];
        }
        $this->user->updateLanguage($user_id, $data['language']);
        return ["message" => "Idioma actualizado com sucesso"];
    }

    public function getAllUsers() {
        return $this->user->getAll();
    }

    public function deleteUser($id) {
        $this->user->delete($id);
        return ["message" => "Utilizador removido com sucesso"];
    }
}
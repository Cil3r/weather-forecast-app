<?php
require_once __DIR__ . '/../config/database.php';

class User {
    private $conn;
    private $table = "users";

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function findByEmail($email) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function findById($id) {
        $stmt = $this->conn->prepare("SELECT id, name, email, role, language, created_at FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($name, $email, $password) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (name, email, password) VALUES (?, ?, ?)");
        return $stmt->execute([$name, $email, $hash]);
    }

    public function updateLanguage($id, $lang) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET language = ? WHERE id = ?");
        return $stmt->execute([$lang, $id]);
    }

    public function saveResetToken($email, $token, $expires) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET reset_token = ?, reset_expires = ? WHERE email = ?");
        return $stmt->execute([$token, $expires, $email]);
    }

    public function resetPassword($token, $password) {
        $user = $this->conn->prepare("SELECT * FROM {$this->table} WHERE reset_token = ? AND reset_expires > NOW()");
        $user->execute([$token]);
        $row = $user->fetch();
        if (!$row) return false;
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?");
        return $stmt->execute([$hash, $row['id']]);
    }

    public function getAll() {
        $stmt = $this->conn->prepare("SELECT id, name, email, role, language, created_at FROM {$this->table}");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
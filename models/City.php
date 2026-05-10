<?php
require_once __DIR__ . '/../config/database.php';

class City {
    private $conn;
    private $table = "cities";

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getByUser($user_id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function create($user_id, $name, $country, $lat, $lon) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (user_id, name, country, lat, lon) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$user_id, $name, $country, $lat, $lon]);
    }

    public function delete($id, $user_id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = ? AND user_id = ?");
        return $stmt->execute([$id, $user_id]);
    }
}
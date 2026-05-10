<?php
require_once __DIR__ . '/../config/database.php';

class WeatherHistory {
    private $conn;
    private $table = "weather_history";

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function save($user_id, $city_name, $weather_data) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (user_id, city_name, weather_data) VALUES (?, ?, ?)");
        return $stmt->execute([$user_id, $city_name, json_encode($weather_data)]);
    }

    public function getByUser($user_id) {
        $stmt = $this->conn->prepare("SELECT id, city_name, weather_data, searched_at FROM {$this->table} WHERE user_id = ? ORDER BY searched_at DESC LIMIT 20");
        $stmt->execute([$user_id]);
        $rows = $stmt->fetchAll();
        foreach ($rows as &$row) {
            $row['weather_data'] = json_decode($row['weather_data'], true);
        }
        return $rows;
    }

    public function getAll() {
        $stmt = $this->conn->prepare("
            SELECT wh.id, wh.city_name, wh.weather_data, wh.searched_at, u.name as user_name, u.email
            FROM {$this->table} wh
            JOIN users u ON wh.user_id = u.id
            ORDER BY wh.searched_at DESC
        ");
        $stmt->execute();
        $rows = $stmt->fetchAll();
        foreach ($rows as &$row) {
            $row['weather_data'] = json_decode($row['weather_data'], true);
        }
        return $rows;
    }

    public function deleteByUser($user_id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE user_id = ?");
        return $stmt->execute([$user_id]);
    }
}
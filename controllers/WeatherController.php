<?php
require_once __DIR__ . '/../models/WeatherHistory.php';
require_once __DIR__ . '/../models/City.php';

class WeatherController {
    private $history;
    private $city;
    private $apiKey = "bd5e378503939ddaee76f12ad7a97608";

    public function __construct() {
        $this->history = new WeatherHistory();
        $this->city = new City();
    }

    public function getWeather($city_name, $user_id) {
        if (empty($city_name)) {
            http_response_code(400);
            return ["error" => "Nome da cidade é obrigatório"];
        }

        $url = "https://api.openweathermap.org/data/2.5/weather?q=" . urlencode($city_name) . "&appid={$this->apiKey}&units=metric&lang=pt";
        $response = file_get_contents($url);

        if (!$response) {
            http_response_code(404);
            return ["error" => "Cidade não encontrada"];
        }

        $data = json_decode($response, true);

        if ($data['cod'] !== 200) {
            http_response_code(404);
            return ["error" => "Cidade não encontrada"];
        }

        $this->history->save($user_id, $city_name, $data);

        return $data;
    }

    public function getForecast($city_name) {
        if (empty($city_name)) {
            http_response_code(400);
            return ["error" => "Nome da cidade é obrigatório"];
        }

        $url = "https://api.openweathermap.org/data/2.5/forecast?q=" . urlencode($city_name) . "&appid={$this->apiKey}&units=metric&lang=pt";
        $response = file_get_contents($url);

        if (!$response) {
            http_response_code(404);
            return ["error" => "Cidade não encontrada"];
        }

        return json_decode($response, true);
    }

    public function getHistory($user_id) {
        return $this->history->getByUser($user_id);
    }

    public function clearHistory($user_id) {
        $this->history->deleteByUser($user_id);
        return ["message" => "Histórico apagado com sucesso"];
    }

    public function getFavorites($user_id) {
        return $this->city->getByUser($user_id);
    }

    public function addFavorite($user_id, $data) {
        if (empty($data['name']) || empty($data['country'])) {
            http_response_code(400);
            return ["error" => "Nome e país são obrigatórios"];
        }
        $this->city->create($user_id, $data['name'], $data['country'], $data['lat'] ?? 0, $data['lon'] ?? 0);
        return ["message" => "Cidade adicionada aos favoritos"];
    }

    public function removeFavorite($user_id, $city_id) {
        $this->city->delete($city_id, $user_id);
        return ["message" => "Cidade removida dos favoritos"];
    }

    public function exportCSV($user_id) {
        $rows = $this->history->getByUser($user_id);
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=historico_tempo.csv');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Cidade', 'Temperatura', 'Descrição', 'Humidade', 'Vento', 'Data']);
        foreach ($rows as $row) {
            $w = $row['weather_data'];
            fputcsv($out, [
                $row['city_name'],
                $w['main']['temp'] . '°C',
                $w['weather'][0]['description'] ?? '',
                $w['main']['humidity'] . '%',
                $w['wind']['speed'] . ' m/s',
                $row['searched_at']
            ]);
        }
        fclose($out);
        exit();
    }
}
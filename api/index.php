<?php
header("Access-Control-Allow-Origin: http://localhost:4200");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/WeatherController.php';
require_once __DIR__ . '/../controllers/UserController.php';
require_once __DIR__ . '/../middleware/auth.php';

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = str_replace('/backend/api', '', $uri);
$body = json_decode(file_get_contents("php://input"), true) ?? [];

$auth = new AuthController();
$weather = new WeatherController();
$userCtrl = new UserController();

if ($uri === '/auth/register' && $method === 'POST') {
    echo json_encode($auth->register($body));

} elseif ($uri === '/auth/login' && $method === 'POST') {
    echo json_encode($auth->login($body));

} elseif ($uri === '/auth/forgot-password' && $method === 'POST') {
    echo json_encode($auth->forgotPassword($body));

} elseif ($uri === '/auth/reset-password' && $method === 'POST') {
    echo json_encode($auth->resetPassword($body));

} elseif ($uri === '/weather' && $method === 'GET') {
    $user = authenticate();
    $city = $_GET['city'] ?? '';
    echo json_encode($weather->getWeather($city, $user['id']));

} elseif ($uri === '/weather/forecast' && $method === 'GET') {
    $user = authenticate();
    $city = $_GET['city'] ?? '';
    echo json_encode($weather->getForecast($city));

} elseif ($uri === '/weather/history' && $method === 'GET') {
    $user = authenticate();
    echo json_encode($weather->getHistory($user['id']));

} elseif ($uri === '/weather/history' && $method === 'DELETE') {
    $user = authenticate();
    echo json_encode($weather->clearHistory($user['id']));

} elseif ($uri === '/weather/export' && $method === 'GET') {
    $user = authenticate();
    $weather->exportCSV($user['id']);

} elseif ($uri === '/cities' && $method === 'GET') {
    $user = authenticate();
    echo json_encode($weather->getFavorites($user['id']));

} elseif ($uri === '/cities' && $method === 'POST') {
    $user = authenticate();
    echo json_encode($weather->addFavorite($user['id'], $body));

} elseif (preg_match('/^\/cities\/(\d+)$/', $uri, $m) && $method === 'DELETE') {
    $user = authenticate();
    echo json_encode($weather->removeFavorite($user['id'], $m[1]));

} elseif ($uri === '/user/profile' && $method === 'GET') {
    $user = authenticate();
    echo json_encode($userCtrl->getProfile($user['id']));

} elseif ($uri === '/user/language' && $method === 'PUT') {
    $user = authenticate();
    echo json_encode($userCtrl->updateLanguage($user['id'], $body));

} elseif ($uri === '/admin/users' && $method === 'GET') {
    authenticateAdmin();
    echo json_encode($userCtrl->getAllUsers());

} elseif (preg_match('/^\/admin\/users\/(\d+)$/', $uri, $m) && $method === 'DELETE') {
    authenticateAdmin();
    echo json_encode($userCtrl->deleteUser($m[1]));

} else {
    http_response_code(404);
    echo json_encode(["error" => "Rota não encontrada"]);
}
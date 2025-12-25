<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/CountryController.php';
require_once __DIR__ . '/controllers/ClientController.php';
require_once __DIR__ . '/controllers/TourController.php';

// Получаем метод запроса
$method = $_SERVER['REQUEST_METHOD'];

// Обрабатываем OPTIONS запросы для CORS
if ($method == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Получаем URI и разбираем его
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = explode('/', $uri);

// Определяем ресурс и ID
$resource = isset($uri[2]) ? $uri[2] : null;
$id = isset($uri[3]) ? $uri[3] : null;

// Подключение к базе данных
$database = new Database();
$db = $database->getConnection();

// Маршрутизация
try {
    switch($resource) {
        case 'countries':
            $controller = new CountryController($db);
            $controller->handleRequest($method, $id);
            break;
        case 'clients':
            $controller = new ClientController($db);
            $controller->handleRequest($method, $id);
            break;
        case 'tours':
            $controller = new TourController($db);
            $controller->handleRequest($method, $id);
            break;
        default:
            http_response_code(404);
            echo json_encode(["message" => "Resource not found"]);
    }
} catch(Exception $e) {
    http_response_code(500);
    echo json_encode(["message" => "Internal server error: " . $e->getMessage()]);
}
?>
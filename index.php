<?php
// Habilitar errores para debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Cargar variables de entorno desde .env
if (file_exists(__DIR__ . '/.env')) {
    $lines = file(__DIR__ . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0)
            continue;
        list($name, $value) = explode('=', $line, 2);
        $_ENV[trim($name)] = trim($value);
        putenv(trim($name) . '=' . trim($value));
    }
}

// Cargar autoloader de Composer
if (!file_exists(__DIR__ . '/vendor/autoload.php')) {
    die(json_encode([
        'error' => 'Composer autoloader not found. Run: composer install'
    ]));
}
require_once __DIR__ . '/vendor/autoload.php';

// Headers CORS para permitir comunicación con Node.js
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

// Manejar preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

use App\Controllers\ReportController;

// Router simple
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

$controller = new ReportController();

try {
    switch ($uri) {
        case '/generate':
            if ($method === 'POST') {
                $input = json_decode(file_get_contents('php://input'), true);
                $controller->generateMonthlyReport($input);
            } else {
                http_response_code(405);
                echo json_encode(['error' => 'Method not allowed']);
            }
            break;

        case (preg_match('/^\/download\/(.+)$/', $uri, $matches) ? true : false):
            if ($method === 'GET') {
                $controller->downloadReport($matches[1]);
            } else {
                http_response_code(405);
                echo json_encode(['error' => 'Method not allowed']);
            }
            break;

        case '/list':
            if ($method === 'GET') {
                $controller->listReports();
            } else {
                http_response_code(405);
                echo json_encode(['error' => 'Method not allowed']);
            }
            break;

        case '/':
        case '/health':
            echo json_encode([
                'status' => 'ok',
                'service' => 'PDF Generation Service',
                'version' => '1.0.0'
            ]);
            break;

        default:
            http_response_code(404);
            echo json_encode(['error' => 'Endpoint not found']);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Internal server error',
        'message' => $e->getMessage()
    ]);
}

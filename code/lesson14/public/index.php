<?php
declare(strict_types=1);
require_once __DIR__ . '/../vendor/autoload.php';

use App\Controller\ProductController;
use App\Http\Response;
use App\Model\ProductValidator;
use App\Repository\PdoProductRepository;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'use_strict_mode' => true,
]);
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

try {
    $pdo = new PDO(
        sprintf(
            'mysql:host=%s;dbname=%s;charset=utf8mb4',
            getenv('DB_HOST') ?: '127.0.0.1',
            getenv('DB_NAME') ?: 'shop'
        ),
        getenv('DB_USER') ?: 'shop_app',
        getenv('DB_PASS') ?: '',
        [PDO::ATTR_EMULATE_PREPARES => false]
    );
    $twig = new Environment(
        new FilesystemLoader(__DIR__ . '/../templates'),
        ['strict_variables' => true]
    );
    $twig->addGlobal('csrf_token', $_SESSION['csrf']);

    $controller = new ProductController(
        new PdoProductRepository($pdo),
        new ProductValidator(),
        $twig
    );

    $method = $_SERVER['REQUEST_METHOD'];
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $sent = $_POST['csrf'] ?? '';

    if ($method === 'POST' && (!is_string($sent) || !hash_equals($_SESSION['csrf'], $sent))) {
        $response = new Response('សំណើមិនត្រឹមត្រូវ', 403);
    } else {
        $response = match ("$method $path") {
            'GET /' => Response::redirect('/products'),
            'GET /products' => $controller->list(),
            'GET /products/new' => $controller->form(),
            'POST /products' => $controller->create($_POST),
            default => new Response('រកទំព័រមិនឃើញ', 404),
        };
    }
} catch (Throwable $e) {
    error_log((string) $e);
    $response = new Response('មានបញ្ហាបច្ចេកទេស', 500);
}

$response->send();

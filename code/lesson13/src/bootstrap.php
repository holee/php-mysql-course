<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/ProductRepository.php';
require_once __DIR__ . '/validate.php';
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/auth.php';

set_exception_handler(function (Throwable $e): void {
    error_log((string) $e);
    http_response_code(500);
    echo 'មានបញ្ហាបច្ចេកទេស។ សូមព្យាយាមម្តងទៀត។';
});

function e(string|int|null $text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never
{
    header("Location: $url", true, 303);
    exit;
}

startSecureSession();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
}

$pdo = connect();
$repo = new ProductRepository($pdo);

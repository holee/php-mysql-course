<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/products.php';
require_once __DIR__ . '/../src/cart.php';

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

$products = allProducts();
$cart = $_SESSION['cart'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $qty = (int) ($_POST['qty'] ?? 0);

    $_SESSION['cart'] = match ($_POST['action'] ?? '') {
        'add' => addToCart($cart, $id, $products),
        'update' => setQuantity($cart, $id, $qty),
        'remove' => setQuantity($cart, $id, 0),
        'clear' => [],
        default => $cart,
    };
    header('Location: ?page=cart', true, 303);
    exit;
}

$template = match ($_GET['page'] ?? 'home') {
    'home' => 'home.php',
    'cart' => 'cart.php',
    default => null,
};

if ($template === null) {
    http_response_code(404);
    $template = 'not_found.php';
}

$views = __DIR__ . '/../templates';
require $views . '/header.php';
require $views . '/' . $template;
require $views . '/footer.php';

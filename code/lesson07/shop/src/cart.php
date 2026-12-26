<?php
declare(strict_types=1);

function addToCart(array $cart, int $id, array $products): array
{
    if (isset($products[$id])) {
        $cart[$id] = min(($cart[$id] ?? 0) + 1, 99);
    }
    return $cart;
}

function setQuantity(array $cart, int $id, int $qty): array
{
    if ($qty <= 0) {
        unset($cart[$id]);
    } elseif (isset($cart[$id])) {
        $cart[$id] = min($qty, 99);
    }
    return $cart;
}

function cartTotal(array $cart, array $products): int
{
    $total = 0;
    foreach ($cart as $id => $qty) {
        $total += $products[$id]['price'] * $qty;
    }
    return $total;
}

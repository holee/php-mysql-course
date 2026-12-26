<?php
declare(strict_types=1);

function placeOrder(PDO $pdo, int $customerId, int $productId, int $qty): int
{
    if ($qty <= 0) {
        throw new InvalidArgumentException('ចំនួនត្រូវធំជាងសូន្យ');
    }
    $pdo->beginTransaction();
    try {
        // ដកស្តុកតែពេលនៅគ្រប់គ្រាន់
        $stock = $pdo->prepare(
            'UPDATE products SET stock = stock - :qty WHERE id = :id AND stock >= :min'
        );
        $stock->execute(['qty' => $qty, 'id' => $productId, 'min' => $qty]);
        if ($stock->rowCount() === 0) {
            throw new RuntimeException('ស្តុកមិនគ្រប់');
        }

        $order = $pdo->prepare('INSERT INTO orders (customer_id) VALUES (:c)');
        $order->execute(['c' => $customerId]);
        $orderId = (int) $pdo->lastInsertId();

        $item = $pdo->prepare(
            'INSERT INTO order_items (order_id, product_id, quantity, unit_price)
             SELECT :order_id, id, :qty, price FROM products WHERE id = :id'
        );
        $item->execute(['order_id' => $orderId, 'qty' => $qty, 'id' => $productId]);

        $pdo->commit();
        return $orderId;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

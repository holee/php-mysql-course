<?php
declare(strict_types=1);

namespace App\Repository;

use App\Model\Product;
use PDO;

final class PdoProductRepository implements ProductRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function all(): array
    {
        $rows = $this->pdo
            ->query('SELECT id, name, price, stock, category_id FROM products ORDER BY id DESC')
            ->fetchAll(PDO::FETCH_ASSOC);
        return array_map(
            fn(array $r): Product => new Product(
                (int) $r['id'],
                $r['name'],
                (string) $r['price'],
                (int) $r['stock'],
                (int) $r['category_id'],
            ),
            $rows
        );
    }

    public function categories(): array
    {
        return $this->pdo
            ->query('SELECT id, name FROM categories ORDER BY name')
            ->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function add(Product $product): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO products (name, price, stock, category_id)
             VALUES (:name, :price, :stock, :category_id)'
        );
        $stmt->execute([
            'name' => $product->name,
            'price' => $product->price,
            'stock' => $product->stock,
            'category_id' => $product->categoryId,
        ]);
        return (int) $this->pdo->lastInsertId();
    }
}

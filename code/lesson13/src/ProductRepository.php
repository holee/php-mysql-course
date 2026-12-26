<?php
declare(strict_types=1);

final class ProductRepository
{
    private const SORTS = [
        'name' => 'p.name ASC',
        'price' => 'p.price ASC',
        'newest' => 'p.id DESC',
    ];

    public function __construct(private PDO $pdo)
    {
    }

    public function search(string $keyword = '', string $sort = 'newest'): array
    {
        $order = self::SORTS[$sort] ?? self::SORTS['newest'];
        $stmt = $this->pdo->prepare(
            "SELECT p.*, c.name AS category
             FROM products p
             JOIN categories c ON c.id = p.category_id
             WHERE p.name LIKE :keyword
             ORDER BY $order"
        );
        $stmt->execute(['keyword' => '%' . addcslashes($keyword, '%_\\') . '%']);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function categories(): array
    {
        return $this->pdo
            ->query('SELECT id, name FROM categories ORDER BY name')
            ->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function create(array $p): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO products (category_id, name, price, stock)
             VALUES (:category_id, :name, :price, :stock)'
        );
        $stmt->execute($this->values($p));
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $p): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE products
             SET category_id = :category_id, name = :name, price = :price, stock = :stock
             WHERE id = :id'
        );
        $stmt->execute($this->values($p) + ['id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }

    private function values(array $p): array
    {
        return [
            'category_id' => $p['category_id'],
            'name' => $p['name'],
            'price' => $p['price'],
            'stock' => $p['stock'],
        ];
    }
}

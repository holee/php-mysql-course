<?php
declare(strict_types=1);

namespace App\Repository;

use App\Model\Product;

final class InMemoryProductRepository implements ProductRepository
{
    /** @param Product[] $products */
    public function __construct(private array $products = [])
    {
    }

    public function all(): array
    {
        return $this->products;
    }

    public function categories(): array
    {
        return [1 => 'គ្រឿងបន្ថែម'];
    }

    public function add(Product $product): int
    {
        $this->products[] = $product;
        return count($this->products);
    }
}

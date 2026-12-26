<?php
declare(strict_types=1);

namespace App\Model;

final class Product
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $name,
        public readonly string $price,
        public readonly int $stock,
        public readonly int $categoryId,
    ) {
    }

    public function isAvailable(): bool
    {
        return $this->stock > 0;
    }
}

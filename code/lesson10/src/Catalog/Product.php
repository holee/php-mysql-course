<?php
declare(strict_types=1);

namespace App\Catalog;

use App\Exception\InvalidProduct;

abstract class Product
{
    public function __construct(
        public readonly string $name,
        public readonly int $priceCents,
    ) {
        if (trim($name) === '') {
            throw InvalidProduct::emptyName();
        }
        if ($priceCents < 0) {
            throw InvalidProduct::negativePrice($priceCents);
        }
    }

    public function formatPrice(): string
    {
        return '$' . number_format($this->priceCents / 100, 2);
    }

    abstract public function describe(): string;
}

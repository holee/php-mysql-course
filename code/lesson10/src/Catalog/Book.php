<?php
declare(strict_types=1);

namespace App\Catalog;

final class Book extends Product
{
    public function __construct(string $name, int $priceCents, private string $author)
    {
        parent::__construct($name, $priceCents);
    }

    public function describe(): string
    {
        return "{$this->name} ({$this->author}) {$this->formatPrice()}";
    }
}

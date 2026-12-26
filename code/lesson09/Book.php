<?php
declare(strict_types=1);
require_once __DIR__ . '/Product.php';

final class Book extends Product
{
    public function __construct(string $name, int $priceCents, private string $author)
    {
        parent::__construct($name, $priceCents);
    }

    public function describe(): string
    {
        return "សៀវភៅ {$this->getName()} និពន្ធដោយ {$this->author} ({$this->formatPrice()})";
    }
}

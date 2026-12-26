<?php
declare(strict_types=1);

namespace App\Catalog;

final class Course extends Product
{
    public function __construct(string $name, int $priceCents, private int $hours)
    {
        parent::__construct($name, $priceCents);
    }

    public function describe(): string
    {
        return "{$this->name} {$this->hours} ម៉ោង {$this->formatPrice()}";
    }
}

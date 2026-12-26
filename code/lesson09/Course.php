<?php
declare(strict_types=1);
require_once __DIR__ . '/Product.php';

final class Course extends Product
{
    public function __construct(string $name, int $priceCents, private int $hours)
    {
        parent::__construct($name, $priceCents);
    }

    public function describe(): string
    {
        return "វគ្គ {$this->getName()} រយៈពេល {$this->hours} ម៉ោង ({$this->formatPrice()})";
    }
}

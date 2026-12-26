<?php
declare(strict_types=1);

abstract class Product
{
    public function __construct(
        private string $name,
        private int $priceCents,
    ) {
        if (trim($name) === '' || $priceCents < 0) {
            throw new InvalidArgumentException('ឈ្មោះ ឬតម្លៃមិនត្រឹមត្រូវ');
        }
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPriceCents(): int
    {
        return $this->priceCents;
    }

    public function formatPrice(): string
    {
        return '$' . number_format($this->priceCents / 100, 2);
    }

    abstract public function describe(): string;
}

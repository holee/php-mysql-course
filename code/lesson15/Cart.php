<?php
declare(strict_types=1);

final class Cart
{
    /** @var array<int,int> */
    private array $items = [];

    public function add(int $productId, int $qty): void
    {
        if ($qty <= 0) {
            throw new InvalidArgumentException('ចំនួនត្រូវធំជាងសូន្យ');
        }
        $this->items[$productId] = ($this->items[$productId] ?? 0) + $qty;
    }

    public function count(): int
    {
        return array_sum($this->items);
    }
}

$cart = new Cart();
$cart->add(1, 2);
$cart->add(1, 1);
$cart->add(5, 4);
echo $cart->count(), "\n";

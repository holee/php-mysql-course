<?php
declare(strict_types=1);

namespace App\Repository;

use App\Model\Product;

interface ProductRepository
{
    /** @return Product[] */
    public function all(): array;

    /** @return array<int,string> */
    public function categories(): array;

    public function add(Product $product): int;
}

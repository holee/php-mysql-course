<?php
declare(strict_types=1);
require_once __DIR__ . '/Book.php';
require_once __DIR__ . '/Course.php';

/** @var Product[] $items */
$items = [
    new Book('PHP ងាយៗ', 1250, 'សុខា'),
    new Course('MySQL មូលដ្ឋាន', 4500, 20),
];

$total = 0;
foreach ($items as $item) {
    echo $item->describe(), "\n";
    $total += $item->getPriceCents();
}
echo 'សរុប៖ $', number_format($total / 100, 2), "\n";

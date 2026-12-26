<?php
declare(strict_types=1);
require_once __DIR__ . '/vendor/autoload.php';

use App\Catalog\Book;
use App\Catalog\Course;
use App\Exception\InvalidProduct;

echo (new Book('PHP ងាយៗ', 1250, 'សុខា'))->describe(), "\n";
echo (new Course('MySQL', 4500, 20))->describe(), "\n";

try {
    new Book('ខុស', -100, 'ដារ៉ា');
} catch (InvalidProduct $e) {
    echo 'កំហុស៖ ', $e->getMessage(), "\n";
}

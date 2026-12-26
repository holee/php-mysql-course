<?php
declare(strict_types=1);

function allProducts(): array
{
    return [
        1 => ['name' => 'ក្តារចុច', 'price' => 1500],
        2 => ['name' => 'កណ្តុរ', 'price' => 850],
        3 => ['name' => 'អេក្រង់', 'price' => 12000],
    ];
}

function money(int $cents): string
{
    return '$' . number_format($cents / 100, 2);
}

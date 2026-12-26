<?php
declare(strict_types=1);

function passed(array $students, int $min): array
{
    $result = array_filter($students, fn(array $s): bool => $s['score'] >= $min);
    usort($result, fn(array $a, array $b): int => $b['score'] <=> $a['score']);
    return $result;
}

$list = [
    ['name' => 'Dara', 'score' => 45],
    ['name' => 'Sokha', 'score' => 70],
    ['name' => 'Bopha', 'score' => 88],
];
echo implode(', ', array_column(passed($list, 50), 'name')), "\n";

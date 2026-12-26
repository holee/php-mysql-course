<?php
declare(strict_types=1);

function findByName(array $students, string $keyword): array
{
    return array_values(array_filter(
        $students,
        fn(array $s): bool => mb_stripos($s['name'], $keyword) !== false
    ));
}

function sortByScore(array $students): array
{
    usort($students, fn(array $a, array $b): int => $b['score'] <=> $a['score']);
    return $students;
}

function averageScore(array $students): ?float
{
    if ($students === []) {
        return null;
    }
    return array_sum(array_column($students, 'score')) / count($students);
}

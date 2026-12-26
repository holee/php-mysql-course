<?php
declare(strict_types=1);
require_once __DIR__ . '/score_functions.php';

$students = [
    ['name' => 'ចាន់ សុខា', 'score' => 78],
    ['name' => 'លី ដារ៉ា', 'score' => 92],
    ['name' => 'សុខ មករា', 'score' => 65],
];

foreach (sortByScore($students) as $rank => $s) {
    printf("%d. %s (%d)\n", $rank + 1, $s['name'], $s['score']);
}
printf("មធ្យមភាគ៖ %.2f\n", averageScore($students));
echo "ស្វែងរក សុខ៖ ", count(findByName($students, 'សុខ')), " នាក់\n";

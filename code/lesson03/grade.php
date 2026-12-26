<?php
$attendance = 95;
$labs = 80;
$midterm = 72;
$project = 88;
$final = 65;

$total = $attendance * 0.10
    + $labs * 0.20
    + $midterm * 0.20
    + $project * 0.25
    + $final * 0.25;

$grade = match (true) {
    $total >= 85 => 'A',
    $total >= 70 => 'B',
    $total >= 50 => 'C',
    default => 'F',
};

printf("ពិន្ទុសរុប៖ %.2f និទ្ទេស៖ %s\n", $total, $grade);

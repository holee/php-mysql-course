<?php
date_default_timezone_set('Asia/Phnom_Penh');

const UNIVERSITY = 'សាកលវិទ្យាល័យរបស់ខ្ញុំ';

$name = 'ចាន់ សុខា';
$major = 'ព័ត៌មានវិទ្យា';
$birthYear = 2006;
$age = (int) date('Y') - $birthYear;
$today = date('d/m/Y');
?>
<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title><?= $name ?></title>
</head>
<body>
    <h1><?= $name ?></h1>
    <ul>
        <li>សាលា៖ <?= UNIVERSITY ?></li>
        <li>ជំនាញ៖ <?= $major ?></li>
        <li>អាយុប្រហែល៖ <?= $age ?> ឆ្នាំ</li>
    </ul>
    <p>កាលបរិច្ឆេទ៖ <?= $today ?></p>
</body>
</html>

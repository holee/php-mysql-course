<?php
declare(strict_types=1);
session_start();

if (isset($_GET['reset'])) {
    unset($_SESSION['visits']);
    header('Location: counter.php');
    exit;
}

$_SESSION['visits'] = ($_SESSION['visits'] ?? 0) + 1;
?>
<!DOCTYPE html>
<html lang="km">
<head><meta charset="UTF-8"><title>រាប់ចំនួន</title></head>
<body>
<p>អ្នកបានបើកទំព័រនេះ <?= $_SESSION['visits'] ?> ដង។</p>
<a href="?reset=1">ចាប់ផ្តើមឡើងវិញ</a>
</body>
</html>

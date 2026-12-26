<?php
declare(strict_types=1);

const LANGUAGES = ['km' => 'ខ្មែរ', 'en' => 'English'];

$lang = $_COOKIE['lang'] ?? 'km';
if (isset($_GET['lang']) && is_string($_GET['lang'])) {
    $lang = $_GET['lang'];
}
if (!is_string($lang) || !isset(LANGUAGES[$lang])) {
    $lang = 'km';
}

setcookie('lang', $lang, [
    'expires' => time() + 30 * 24 * 60 * 60,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head><meta charset="UTF-8"><title>ភាសា</title></head>
<body>
<h1><?= $lang === 'km' ? 'សូមស្វាគមន៍' : 'Welcome' ?></h1>
<?php foreach (LANGUAGES as $code => $label): ?>
    <a href="?lang=<?= $code ?>"><?= $label ?></a>
<?php endforeach; ?>
</body>
</html>

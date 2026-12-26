<?php
declare(strict_types=1);
require_once __DIR__ . '/../guestbook.php';

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

$name = $text = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $text = trim((string) ($_POST['text'] ?? ''));
    $photo = null;

    if ($name === '' || mb_strlen($name) > 60) {
        $errors[] = 'ឈ្មោះត្រូវមាន ១ ដល់ ៦០ តួ';
    }
    if ($text === '' || mb_strlen($text) > 500) {
        $errors[] = 'សារត្រូវមាន ១ ដល់ ៥០០ តួ';
    }

    $file = $_FILES['photo'] ?? null;
    $hasFile = $file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE;
    if ($hasFile) {
        [$ext, $error] = checkImage($file);
        if ($error !== null) {
            $errors[] = $error;
        }
    }

    if ($errors === []) {
        if ($hasFile) {
            if (!is_dir(UPLOAD_DIR)) {
                mkdir(UPLOAD_DIR, 0755, true);
            }
            $photo = bin2hex(random_bytes(16)) . '.' . $ext;
            move_uploaded_file($file['tmp_name'], UPLOAD_DIR . '/' . $photo);
        }
        saveMessage($name, $text, $photo);
        header('Location: index.php', true, 303);
        exit;
    }
}
$messages = loadMessages();
?>
<!DOCTYPE html>
<html lang="km">
<head><meta charset="UTF-8"><title>សៀវភៅភ្ញៀវ</title></head>
<body>
<h1>សៀវភៅភ្ញៀវ</h1>
<?php foreach ($errors as $error): ?>
    <p style="color:#b91c1c"><?= e($error) ?></p>
<?php endforeach; ?>

<form method="post" enctype="multipart/form-data">
    <p><input name="name" placeholder="ឈ្មោះ" value="<?= e($name) ?>"></p>
    <p><textarea name="text" placeholder="សារ"><?= e($text) ?></textarea></p>
    <p><input type="file" name="photo" accept="image/*"></p>
    <button>ផ្ញើ</button>
</form>

<?php foreach ($messages as $m): ?>
    <article>
        <h3><?= e($m['name']) ?> <small><?= e($m['time']) ?></small></h3>
        <p><?= nl2br(e($m['text'])) ?></p>
        <?php if ($m['photo'] !== null): ?>
            <img src="uploads/<?= e($m['photo']) ?>" width="200" alt="រូបភាពពី <?= e($m['name']) ?>">
        <?php endif; ?>
    </article>
<?php endforeach; ?>
</body>
</html>

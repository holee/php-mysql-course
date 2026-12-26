<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/bootstrap.php';

$email = '';
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    if (login($pdo, $email, $password)) {
        redirect('index.php');
    }
    $error = 'អ៊ីមែល ឬពាក្យសម្ងាត់មិនត្រឹមត្រូវ';
}
?>
<!DOCTYPE html>
<html lang="km">
<head><meta charset="UTF-8"><title>ចូលគណនី</title></head>
<body>
<h1>ចូលគណនី</h1>
<?php if ($error !== null): ?><p role="alert"><?= e($error) ?></p><?php endif; ?>
<form method="post">
    <?= csrfField() ?>
    <p><label>អ៊ីមែល <input type="email" name="email" value="<?= e($email) ?>" autocomplete="username"></label></p>
    <p><label>ពាក្យសម្ងាត់ <input type="password" name="password" autocomplete="current-password"></label></p>
    <button>ចូល</button>
</form>
</body>
</html>

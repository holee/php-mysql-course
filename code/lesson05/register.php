<?php
declare(strict_types=1);
require_once __DIR__ . '/validate.php';

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

$data = ['name' => '', 'email' => '', 'age' => '', 'year' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($data) as $key) {
        $data[$key] = field($_POST, $key);
    }
    $errors = validateRegistration($data);

    if ($errors === []) {
        // មេរៀនក្រោយ៖ រក្សាទុកទិន្នន័យនៅទីនេះ
        header('Location: register.php?success=1', true, 303);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>ចុះឈ្មោះ</title>
    <style>
        .error { color: #b91c1c; }
        label { display: block; margin-top: 12px; }
    </style>
</head>
<body>
<h1>ចុះឈ្មោះវគ្គសិក្សា</h1>

<?php if (isset($_GET['success'])): ?>
    <p>ការចុះឈ្មោះបានជោគជ័យ។</p>
<?php endif; ?>

<form method="post" novalidate>
    <?php foreach (['name' => 'ឈ្មោះ', 'email' => 'អ៊ីមែល', 'age' => 'អាយុ'] as $key => $label): ?>
        <label for="<?= $key ?>"><?= $label ?></label>
        <input id="<?= $key ?>" name="<?= $key ?>" value="<?= e($data[$key]) ?>">
        <?php if (isset($errors[$key])): ?>
            <span class="error"><?= e($errors[$key]) ?></span>
        <?php endif; ?>
    <?php endforeach; ?>

    <label for="year">ឆ្នាំសិក្សា</label>
    <select id="year" name="year">
        <option value="">-- ជ្រើសរើស --</option>
        <?php foreach (YEARS as $value => $label): ?>
            <option value="<?= $value ?>" <?= $data['year'] === (string) $value ? 'selected' : '' ?>>
                <?= $label ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($errors['year'])): ?>
        <span class="error"><?= e($errors['year']) ?></span>
    <?php endif; ?>

    <p><button>ចុះឈ្មោះ</button></p>
</form>
</body>
</html>

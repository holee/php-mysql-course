<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/bootstrap.php';
requireRole('admin');

$categories = $repo->categories();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: null;
$product = ['name' => '', 'price' => '', 'stock' => '0', 'category_id' => ''];
$errors = [];

if ($id !== null) {
    $found = $repo->find($id);
    if ($found === null) {
        http_response_code(404);
        exit('រកផលិតផលមិនឃើញ');
    }
    $product = $found;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$product, $errors] = validateProduct($_POST, $categories);
    if ($errors === []) {
        if ($id === null) {
            $repo->create($product);
        } else {
            $repo->update($id, $product);
        }
        redirect('index.php');
    }
}
?>
<!DOCTYPE html>
<html lang="km">
<head><meta charset="UTF-8"><title>ផលិតផល</title></head>
<body>
<h1><?= $id === null ? 'បន្ថែម' : 'កែ' ?>ផលិតផល</h1>
<form method="post">
    <?= csrfField() ?>
    <?php foreach (['name' => 'ឈ្មោះ', 'price' => 'តម្លៃ', 'stock' => 'ស្តុក'] as $key => $label): ?>
        <p>
            <label><?= $label ?>
                <input name="<?= $key ?>" value="<?= e($product[$key]) ?>">
            </label>
            <strong><?= e($errors[$key] ?? '') ?></strong>
        </p>
    <?php endforeach; ?>
    <p>
        <label>ប្រភេទ
            <select name="category_id">
                <option value="">-- ជ្រើសរើស --</option>
                <?php foreach ($categories as $cid => $name): ?>
                    <option value="<?= e($cid) ?>"
                        <?= (string) $cid === (string) $product['category_id'] ? 'selected' : '' ?>>
                        <?= e($name) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <strong><?= e($errors['category_id'] ?? '') ?></strong>
    </p>
    <button>រក្សាទុក</button> <a href="index.php">ត្រឡប់</a>
</form>
</body>
</html>

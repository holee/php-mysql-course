<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/bootstrap.php';
requireLogin();

$keyword = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$sort = is_string($_GET['sort'] ?? null) ? $_GET['sort'] : 'newest';
$products = $repo->search($keyword, $sort);
?>
<!DOCTYPE html>
<html lang="km">
<head><meta charset="UTF-8"><title>ផលិតផល</title></head>
<body>
<h1>ផលិតផល</h1>
<form method="post" action="logout.php">
    <?= csrfField() ?>
    <?= e(currentUser()['email']) ?> <button>ចាកចេញ</button>
</form>
<form>
    <input name="q" value="<?= e($keyword) ?>" placeholder="ស្វែងរក">
    <button>ស្វែងរក</button>
</form>
<p><a href="edit.php">បន្ថែមផលិតផល</a></p>
<table border="1" cellpadding="6">
    <tr>
        <th><a href="?sort=name">ឈ្មោះ</a></th>
        <th>ប្រភេទ</th>
        <th><a href="?sort=price">តម្លៃ</a></th>
        <th>ស្តុក</th>
        <th>សកម្មភាព</th>
    </tr>
    <?php foreach ($products as $p): ?>
        <tr>
            <td><?= e($p['name']) ?></td>
            <td><?= e($p['category']) ?></td>
            <td>$<?= e($p['price']) ?></td>
            <td><?= e($p['stock']) ?></td>
            <td>
                <a href="edit.php?id=<?= e($p['id']) ?>">កែ</a>
                <form method="post" action="delete.php" style="display:inline"
                      onsubmit="return confirm('លុបមែនទេ?')">
    <?= csrfField() ?>
                    <input type="hidden" name="id" value="<?= e($p['id']) ?>">
                    <button>លុប</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
</body>
</html>

<?php
$keyword = trim($_GET['q'] ?? '');
?>
<!DOCTYPE html>
<html lang="km">
<head><meta charset="UTF-8"><title>ស្វែងរក</title></head>
<body>
<form method="get">
    <label for="q">ពាក្យស្វែងរក</label>
    <input id="q" name="q" value="<?= htmlspecialchars($keyword) ?>">
    <button>ស្វែងរក</button>
</form>
<?php if ($keyword !== ''): ?>
    <p>អ្នកបានស្វែងរក៖ <?= htmlspecialchars($keyword) ?></p>
<?php endif; ?>
</body>
</html>

<h1>ផលិតផល</h1>
<?php foreach ($products as $id => $p): ?>
    <form method="post">
        <?= htmlspecialchars($p['name']) ?> <?= money($p['price']) ?>
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="id" value="<?= $id ?>">
        <button>ដាក់ក្នុងកន្ត្រក</button>
    </form>
<?php endforeach; ?>

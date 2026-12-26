<h1>កន្ត្រកទំនិញ</h1>
<?php if ($cart === []): ?>
    <p>កន្ត្រកទទេ។</p>
<?php else: ?>
    <?php foreach ($cart as $id => $qty): ?>
        <form method="post">
            <?= htmlspecialchars($products[$id]['name']) ?>
            <input type="hidden" name="id" value="<?= $id ?>">
            <input type="number" name="qty" value="<?= $qty ?>" min="0" max="99">
            <button name="action" value="update">កែចំនួន</button>
            <button name="action" value="remove">លុប</button>
            <?= money($products[$id]['price'] * $qty) ?>
        </form>
    <?php endforeach; ?>
    <p><strong>សរុប៖ <?= money(cartTotal($cart, $products)) ?></strong></p>
    <form method="post"><button name="action" value="clear">សម្អាតកន្ត្រក</button></form>
<?php endif; ?>

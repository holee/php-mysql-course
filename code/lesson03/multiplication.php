<?php $size = 9; ?>
<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>តារាងមេគុណ</title>
    <style>
        table { border-collapse: collapse; }
        td, th { border: 1px solid #999; padding: 6px 12px; text-align: right; }
        .square { background: #fde68a; }
    </style>
</head>
<body>
<h1>តារាងមេគុណ <?= $size ?> × <?= $size ?></h1>
<table>
    <tr>
        <th>×</th>
        <?php for ($col = 1; $col <= $size; $col++): ?>
            <th><?= $col ?></th>
        <?php endfor; ?>
    </tr>
    <?php for ($row = 1; $row <= $size; $row++): ?>
        <tr>
            <th><?= $row ?></th>
            <?php for ($col = 1; $col <= $size; $col++): ?>
                <td class="<?= $row === $col ? 'square' : '' ?>"><?= $row * $col ?></td>
            <?php endfor; ?>
        </tr>
    <?php endfor; ?>
</table>
</body>
</html>

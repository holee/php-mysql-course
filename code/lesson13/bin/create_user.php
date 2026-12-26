<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/db.php';

[, $email, $role] = $argv + [null, '', 'staff'];
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || !in_array($role, ['staff', 'admin'], true)) {
    exit("របៀបប្រើ៖ php bin/create_user.php EMAIL [staff|admin]\n");
}

echo 'ពាក្យសម្ងាត់ (យ៉ាងតិច ១២ តួ)៖ ';
$password = trim((string) fgets(STDIN));
if (mb_strlen($password) < 12) {
    exit("\nពាក្យសម្ងាត់ខ្លីពេក\n");
}

$stmt = connect()->prepare(
    'INSERT INTO users (email, password_hash, role) VALUES (:email, :hash, :role)'
);
$stmt->execute([
    'email' => mb_strtolower($email),
    'hash' => password_hash($password, PASSWORD_DEFAULT),
    'role' => $role,
]);
echo "\nបានបង្កើតគណនី $email\n";

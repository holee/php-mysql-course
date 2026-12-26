<?php
declare(strict_types=1);

function login(PDO $pdo, string $email, string $password): bool
{
    $stmt = $pdo->prepare('SELECT id, email, password_hash, role FROM users WHERE email = :email');
    $stmt->execute(['email' => mb_strtolower($email)]);
    $user = $stmt->fetch();

    // ពិនិត្យ hash ជានិច្ច ទោះគ្មានអ្នកប្រើ ដើម្បីឱ្យពេលឆ្លើយតបស្រដៀងគ្នា
    static $dummy = null;
    $dummy ??= password_hash('not-a-real-password', PASSWORD_DEFAULT);
    $ok = password_verify($password, $user['password_hash'] ?? $dummy);

    if (!$user || !$ok) {
        return false;
    }

    session_regenerate_id(true);
    unset($_SESSION['csrf']);
    $_SESSION['user'] = [
        'id' => $user['id'],
        'email' => $user['email'],
        'role' => $user['role'],
    ];
    return true;
}

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function requireLogin(): void
{
    if (currentUser() === null) {
        redirect('login.php');
    }
}

function requireRole(string $role): void
{
    requireLogin();
    if (currentUser()['role'] !== $role) {
        http_response_code(403);
        exit('អ្នកគ្មានសិទ្ធិធ្វើសកម្មភាពនេះទេ');
    }
}

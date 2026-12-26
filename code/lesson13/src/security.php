<?php
declare(strict_types=1);

function startSecureSession(): void
{
    $https = ($_SERVER['HTTPS'] ?? '') === 'on';
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure' => $https,
        'use_strict_mode' => true,
    ]);
}

function csrfToken(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf" value="' . csrfToken() . '">';
}

function verifyCsrf(): void
{
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals(csrfToken(), $sent)) {
        http_response_code(403);
        exit('សំណើមិនត្រឹមត្រូវ។ សូមបើកទំព័រឡើងវិញ។');
    }
}

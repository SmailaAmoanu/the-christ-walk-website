<?php
require_once __DIR__ . '/bootstrap.php';

function admin_user(): ?array
{
    return $_SESSION['admin_user'] ?? null;
}

function require_admin(): void
{
    if (!admin_user()) {
        set_flash('error', 'Please sign in to continue.');
        redirect_to('admin/login.php');
    }
}

function attempt_login(string $email, string $password): bool
{
    $user = db_one('SELECT * FROM admins WHERE email = ?', [$email]);
    if (!$user || !password_verify($password, $user['password_hash'])) {
        return false;
    }

    $_SESSION['admin_user'] = [
        'id' => $user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
    ];
    return true;
}

function logout_admin(): void
{
    unset($_SESSION['admin_user']);
}

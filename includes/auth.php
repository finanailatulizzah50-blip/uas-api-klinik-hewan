<?php

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function requireLogin(): array
{
    $user = currentUser();
    if (!$user) {
        $accept = (string)($_SERVER['HTTP_ACCEPT'] ?? '');
        if (str_contains($accept, 'text/html')) {
            header('Location: login.php');
            exit;
        }
        json_error('Silakan login terlebih dahulu.', 401);
    }
    return $user;
}

function requireRole(array $roles): array
{
    $user = requireLogin();
    if (!in_array($user['role'], $roles, true)) {
        json_error('Anda tidak memiliki hak akses untuk tindakan ini.', 403);
    }
    return $user;
}

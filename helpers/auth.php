<?php
// ============================================================
// helpers/auth.php  –  Authentication Helpers
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Check whether the current visitor is logged in */
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/** Redirect to login if not authenticated */
function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '/auth/login.php');
        exit;
    }
}

/** Redirect to dashboard if already authenticated */
function redirectIfLoggedIn(): void
{
    if (isLoggedIn()) {
        header('Location: ' . BASE_URL . '/dashboard/index.php');
        exit;
    }
}

/** Return currently logged-in user data */
function currentUser(): array
{
    return [
        'id'    => $_SESSION['user_id']    ?? null,
        'name'  => $_SESSION['user_name']  ?? '',
        'email' => $_SESSION['user_email'] ?? '',
    ];
}

/** Store a flash message in the session */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/** Retrieve and clear the flash message */
function getFlash(): ?array
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

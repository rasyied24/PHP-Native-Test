<?php
// ============================================================
// auth/login_process.php  –  Handles Login POST
// ============================================================

require_once __DIR__ . '/../bootstrap.php';
redirectIfLoggedIn();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/auth/login.php');
}

$email    = sanitize($_POST['email']    ?? '');
$password = sanitize($_POST['password'] ?? '');

// ── Validate inputs ───────────────────────────────────────
if (empty($email) || empty($password)) {
    $_SESSION['login_error'] = 'Please enter both email and password.';
    redirect(BASE_URL . '/auth/login.php');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['login_error'] = 'Invalid email address.';
    redirect(BASE_URL . '/auth/login.php');
}

// ── Fetch user from database ──────────────────────────────
$pdo  = getDB();
$stmt = $pdo->prepare('SELECT id, name, email, password FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

// ── Verify password ───────────────────────────────────────
if (!$user || !password_verify($password, $user['password'])) {
    $_SESSION['login_error'] = 'Incorrect email or password. Please try again.';
    redirect(BASE_URL . '/auth/login.php');
}

// ── Start session ─────────────────────────────────────────
session_regenerate_id(true);   // prevent session fixation

$_SESSION['user_id']    = $user['id'];
$_SESSION['user_name']  = $user['name'];
$_SESSION['user_email'] = $user['email'];

setFlash('success', 'Welcome back, ' . $user['name'] . '!');
redirect(BASE_URL . '/dashboard/index.php');

<?php
// ============================================================
// users/store.php  –  Create User (POST handler)
// ============================================================

require_once __DIR__ . '/../middleware/auth_middleware.php';
require_once __DIR__ . '/../bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/users/index.php');
}

$name            = sanitize($_POST['name']             ?? '');
$email           = sanitize($_POST['email']            ?? '');
$password        = $_POST['password']                  ?? '';
$passwordConfirm = $_POST['password_confirm']          ?? '';

// ── Validate ──────────────────────────────────────────────
$errors = [];

if (empty($name))   $errors['name']  = 'Name is required.';
if (empty($email))  $errors['email'] = 'Email is required.';
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Invalid email format.';

if (empty($password))             $errors['password'] = 'Password is required.';
elseif (strlen($password) < 6)   $errors['password'] = 'Password must be at least 6 characters.';
elseif ($password !== $passwordConfirm) $errors['password'] = 'Passwords do not match.';

// Check email uniqueness
if (empty($errors['email'])) {
    $pdo  = getDB();
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) $errors['email'] = 'This email is already taken.';
}

if (!empty($errors)) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_old']    = ['name' => $name, 'email' => $email];
    redirect(BASE_URL . '/users/create.php');
}

// ── Insert ────────────────────────────────────────────────
$pdo  = getDB();
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
$stmt = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
$stmt->execute([$name, $email, $hash]);

setFlash('success', "User '$name' created successfully.");
redirect(BASE_URL . '/users/index.php');

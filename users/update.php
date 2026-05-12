<?php
// ============================================================
// users/update.php  –  Update User (POST handler)
// ============================================================

require_once __DIR__ . '/../middleware/auth_middleware.php';
require_once __DIR__ . '/../bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/users/index.php');
}

$id              = (int)($_POST['id']              ?? 0);
$name            = sanitize($_POST['name']          ?? '');
$email           = sanitize($_POST['email']         ?? '');
$password        = $_POST['password']               ?? '';
$passwordConfirm = $_POST['password_confirm']       ?? '';

if (!$id) redirect(BASE_URL . '/users/index.php');

// ── Validate ──────────────────────────────────────────────
$errors = [];

if (empty($name))  $errors['name']  = 'Name is required.';
if (empty($email)) $errors['email'] = 'Email is required.';
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Invalid email format.';

if (!empty($password)) {
    if (strlen($password) < 6) $errors['password'] = 'Password must be at least 6 characters.';
    elseif ($password !== $passwordConfirm) $errors['password'] = 'Passwords do not match.';
}

// Email uniqueness (excluding current user)
if (empty($errors['email'])) {
    $pdo  = getDB();
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
    $stmt->execute([$email, $id]);
    if ($stmt->fetch()) $errors['email'] = 'This email is already taken by another user.';
}

if (!empty($errors)) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_old']    = ['name' => $name, 'email' => $email];
    redirect(BASE_URL . '/users/edit.php?id=' . $id);
}

// ── Update ────────────────────────────────────────────────
$pdo = getDB();

if (!empty($password)) {
    $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    $stmt = $pdo->prepare('UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?');
    $stmt->execute([$name, $email, $hash, $id]);
} else {
    $stmt = $pdo->prepare('UPDATE users SET name = ?, email = ? WHERE id = ?');
    $stmt->execute([$name, $email, $id]);
}

setFlash('success', "User '$name' updated successfully.");
redirect(BASE_URL . '/users/index.php');

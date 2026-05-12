<?php
// ============================================================
// users/delete.php  –  Delete User (GET with confirmation)
// ============================================================

require_once __DIR__ . '/../middleware/auth_middleware.php';
require_once __DIR__ . '/../bootstrap.php';

$id          = (int)($_GET['id'] ?? 0);
$currentUser = currentUser();

if (!$id) redirect(BASE_URL . '/users/index.php');

// Prevent self-deletion
if ($id === (int)$currentUser['id']) {
    setFlash('error', 'You cannot delete your own account.');
    redirect(BASE_URL . '/users/index.php');
}

$pdo  = getDB();
$stmt = $pdo->prepare('SELECT name FROM users WHERE id = ?');
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    setFlash('error', 'User not found.');
    redirect(BASE_URL . '/users/index.php');
}

$del = $pdo->prepare('DELETE FROM users WHERE id = ?');
$del->execute([$id]);

setFlash('success', "User '{$user['name']}' deleted.");
redirect(BASE_URL . '/users/index.php');

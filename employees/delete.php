<?php
// ============================================================
// employees/delete.php  –  Delete Employee
// ============================================================

require_once __DIR__ . '/../middleware/auth_middleware.php';
require_once __DIR__ . '/../bootstrap.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect(BASE_URL . '/employees/index.php');

$pdo  = getDB();
$stmt = $pdo->prepare('SELECT id, name, photo FROM employees WHERE id = ?');
$stmt->execute([$id]);
$emp  = $stmt->fetch();

if (!$emp) {
    setFlash('error', 'Employee not found.');
    redirect(BASE_URL . '/employees/index.php');
}

// Delete photo file first
deletePhoto($emp['photo']);

// Delete DB record
$del = $pdo->prepare('DELETE FROM employees WHERE id = ?');
$del->execute([$id]);

setFlash('success', "Employee '{$emp['name']}' deleted.");
redirect(BASE_URL . '/employees/index.php');

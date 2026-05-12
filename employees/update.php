<?php
// ============================================================
// employees/update.php  –  Update Employee (POST handler)
// ============================================================

require_once __DIR__ . '/../middleware/auth_middleware.php';
require_once __DIR__ . '/../bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/employees/index.php');
}

$id          = (int)($_POST['id']       ?? 0);
$name        = sanitize($_POST['name']      ?? '');
$position    = sanitize($_POST['position']  ?? '');
$phone       = sanitize($_POST['phone']     ?? '');
$address     = sanitize($_POST['address']   ?? '');
$removePhoto = !empty($_POST['remove_photo']);

if (!$id) redirect(BASE_URL . '/employees/index.php');

// Fetch current employee to get existing photo filename
$pdo  = getDB();
$stmt = $pdo->prepare('SELECT photo FROM employees WHERE id = ?');
$stmt->execute([$id]);
$emp  = $stmt->fetch();

if (!$emp) {
    setFlash('error', 'Employee not found.');
    redirect(BASE_URL . '/employees/index.php');
}

// ── Validate ──────────────────────────────────────────────
$errors = [];
if (empty($name))     $errors[] = 'Name is required.';
if (empty($position)) $errors[] = 'Position is required.';
if (empty($phone))    $errors[] = 'Phone number is required.';
if (empty($address))  $errors[] = 'Address is required.';

// ── Handle photo ──────────────────────────────────────────
$newPhotoFilename = $emp['photo'];   // keep existing by default

if ($removePhoto) {
    deletePhoto($emp['photo']);
    $newPhotoFilename = null;
}

if (!empty($_FILES['photo']['name'])) {
    try {
        $uploaded = uploadPhoto($_FILES['photo']);

        // Delete old photo after successful upload
        if ($emp['photo'] && $emp['photo'] !== $uploaded) {
            deletePhoto($emp['photo']);
        }
        $newPhotoFilename = $uploaded;
    } catch (RuntimeException $e) {
        $errors[] = 'Photo upload failed: ' . $e->getMessage();
    }
}

if (!empty($errors)) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_old']    = compact('name', 'position', 'phone', 'address');
    redirect(BASE_URL . '/employees/edit.php?id=' . $id);
}

// ── Update ────────────────────────────────────────────────
$stmt = $pdo->prepare(
    'UPDATE employees SET name = ?, position = ?, phone = ?, address = ?, photo = ? WHERE id = ?'
);
$stmt->execute([$name, $position, $phone, $address, $newPhotoFilename, $id]);

setFlash('success', "Employee '$name' updated successfully.");
redirect(BASE_URL . '/employees/index.php');

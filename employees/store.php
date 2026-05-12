<?php
// ============================================================
// employees/store.php  –  Create Employee (POST handler)
// ============================================================

require_once __DIR__ . '/../middleware/auth_middleware.php';
require_once __DIR__ . '/../bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/employees/index.php');
}

$name     = sanitize($_POST['name']     ?? '');
$position = sanitize($_POST['position'] ?? '');
$phone    = sanitize($_POST['phone']    ?? '');
$address  = sanitize($_POST['address']  ?? '');

// ── Validate text fields ──────────────────────────────────
$errors = [];
if (empty($name))     $errors[] = 'Name is required.';
if (empty($position)) $errors[] = 'Position is required.';
if (empty($phone))    $errors[] = 'Phone number is required.';
if (empty($address))  $errors[] = 'Address is required.';

// ── Handle photo upload ───────────────────────────────────
$photoFilename = null;

if (!empty($_FILES['photo']['name'])) {
    try {
        $photoFilename = uploadPhoto($_FILES['photo']);
    } catch (RuntimeException $e) {
        $errors[] = 'Photo upload failed: ' . $e->getMessage();
    }
}

if (!empty($errors)) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_old']    = compact('name', 'position', 'phone', 'address');
    redirect(BASE_URL . '/employees/create.php');
}

// ── Insert ────────────────────────────────────────────────
$pdo  = getDB();
$stmt = $pdo->prepare(
    'INSERT INTO employees (name, position, phone, address, photo) VALUES (?, ?, ?, ?, ?)'
);
$stmt->execute([$name, $position, $phone, $address, $photoFilename]);

setFlash('success', "Employee '$name' added successfully.");
redirect(BASE_URL . '/employees/index.php');

<?php
// ============================================================
// users/edit.php  –  Edit User Form
// ============================================================

require_once __DIR__ . '/../middleware/auth_middleware.php';
require_once __DIR__ . '/../bootstrap.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect(BASE_URL . '/users/index.php');

$pdo  = getDB();
$stmt = $pdo->prepare('SELECT id, name, email FROM users WHERE id = ?');
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    setFlash('error', 'User not found.');
    redirect(BASE_URL . '/users/index.php');
}

$errors = $_SESSION['form_errors'] ?? [];
$old    = $_SESSION['form_old']    ?? $user;
unset($_SESSION['form_errors'], $_SESSION['form_old']);

$pageTitle = 'Edit User';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="app-wrapper">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-wrapper">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

        <main class="main-content">
            <div class="page-header">
                <div>
                    <h4><i class="bi bi-pencil-square me-2 text-accent"></i>Edit User</h4>
                    <p>Editing: <strong><?= e($user['name']) ?></strong></p>
                </div>
                <a href="<?= BASE_URL ?>/users/index.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Back
                </a>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Please fix the following errors:</strong>
                    <ul class="mb-0 mt-2">
                        <?php foreach ($errors as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card" style="max-width:560px;">
                <div class="card-header">
                    <i class="bi bi-person-fill me-2"></i>User Details
                </div>
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/users/update.php" method="POST" novalidate>
                        <input type="hidden" name="id" value="<?= $user['id'] ?>">

                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name"
                                   value="<?= e($old['name'] ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?= e($old['email'] ?? '') ?>" required>
                        </div>

                        <hr class="my-3">
                        <p class="text-muted small mb-3">
                            <i class="bi bi-info-circle me-1"></i>
                            Leave password fields empty to keep the current password.
                        </p>

                        <div class="mb-3">
                            <label for="password" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="password" name="password"
                                   placeholder="Minimum 6 characters">
                        </div>

                        <div class="mb-4">
                            <label for="password_confirm" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="password_confirm" name="password_confirm"
                                   placeholder="Repeat new password">
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-accent">
                                <i class="bi bi-check-lg me-1"></i> Update User
                            </button>
                            <a href="<?= BASE_URL ?>/users/index.php" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

<?php
// ============================================================
// users/index.php  –  List all users
// ============================================================

require_once __DIR__ . '/../middleware/auth_middleware.php';
require_once __DIR__ . '/../bootstrap.php';

$pdo   = getDB();
$users = $pdo->query('SELECT id, name, email, created_at FROM users ORDER BY id DESC')->fetchAll();

$pageTitle = 'User Management';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="app-wrapper">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-wrapper">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

        <main class="main-content">
            <?= flashAlert() ?>

            <div class="page-header">
                <div>
                    <h4><i class="bi bi-people-fill me-2 text-accent"></i>User Management</h4>
                    <p><?= count($users) ?> user(s) registered</p>
                </div>
                <a href="<?= BASE_URL ?>/users/create.php" class="btn btn-accent">
                    <i class="bi bi-plus-lg me-1"></i> Add User
                </a>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    <?php if (empty($users)): ?>
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-people fs-1 d-block mb-3"></i>
                            No users found. <a href="<?= BASE_URL ?>/users/create.php">Add one now.</a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Created</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $i => $user): ?>
                                    <tr>
                                        <td><span class="badge-id"><?= (int)$user['id'] ?></span></td>
                                        <td class="fw-600"><?= e($user['name']) ?></td>
                                        <td class="text-muted"><?= e($user['email']) ?></td>
                                        <td class="text-muted"><?= formatDate($user['created_at']) ?></td>
                                        <td class="text-center">
                                            <a href="<?= BASE_URL ?>/users/edit.php?id=<?= $user['id'] ?>"
                                               class="btn btn-sm btn-outline-primary btn-action me-1">
                                                <i class="bi bi-pencil-fill"></i> Edit
                                            </a>
                                            <a href="<?= BASE_URL ?>/users/delete.php?id=<?= $user['id'] ?>"
                                               class="btn btn-sm btn-outline-danger btn-action"
                                               data-confirm="Delete user '<?= e($user['name']) ?>'? This cannot be undone.">
                                                <i class="bi bi-trash-fill"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

<?php
// ============================================================
// employees/index.php  –  List all employees
// ============================================================

require_once __DIR__ . '/../middleware/auth_middleware.php';
require_once __DIR__ . '/../bootstrap.php';

$pdo       = getDB();
$employees = $pdo->query(
    'SELECT id, name, position, phone, photo, created_at FROM employees ORDER BY id DESC'
)->fetchAll();

$pageTitle = 'Employee Management';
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
                    <h4><i class="bi bi-person-badge-fill me-2 text-accent"></i>Employee Management</h4>
                    <p><?= count($employees) ?> employee(s) on record</p>
                </div>
                <a href="<?= BASE_URL ?>/employees/create.php" class="btn btn-accent">
                    <i class="bi bi-plus-lg me-1"></i> Add Employee
                </a>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    <?php if (empty($employees)): ?>
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-person-badge fs-1 d-block mb-3"></i>
                            No employees yet. <a href="<?= BASE_URL ?>/employees/create.php">Add one now.</a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Photo</th>
                                        <th>Name</th>
                                        <th>Position</th>
                                        <th>Phone</th>
                                        <th>Joined</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($employees as $emp): ?>
                                    <tr>
                                        <td><span class="badge-id"><?= (int)$emp['id'] ?></span></td>
                                        <td>
                                            <?php if ($emp['photo'] && file_exists(BASE_PATH . '/uploads/employees/' . $emp['photo'])): ?>
                                                <img src="<?= BASE_URL ?>/uploads/employees/<?= e($emp['photo']) ?>"
                                                     alt="<?= e($emp['name']) ?>"
                                                     class="emp-photo">
                                            <?php else: ?>
                                                <div class="no-photo-placeholder">
                                                    <i class="bi bi-person"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="fw-600"><?= e($emp['name']) ?></td>
                                        <td><?= e($emp['position']) ?></td>
                                        <td class="text-muted"><?= e($emp['phone']) ?></td>
                                        <td class="text-muted"><?= formatDate($emp['created_at'], 'd M Y') ?></td>
                                        <td class="text-center">
                                            <a href="<?= BASE_URL ?>/employees/edit.php?id=<?= $emp['id'] ?>"
                                               class="btn btn-sm btn-outline-primary btn-action me-1">
                                                <i class="bi bi-pencil-fill"></i> Edit
                                            </a>
                                            <a href="<?= BASE_URL ?>/employees/delete.php?id=<?= $emp['id'] ?>"
                                               class="btn btn-sm btn-outline-danger btn-action"
                                               data-confirm="Delete employee '<?= e($emp['name']) ?>'? This cannot be undone.">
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

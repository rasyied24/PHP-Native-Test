<?php
// ============================================================
// dashboard/index.php
// ============================================================

require_once __DIR__ . '/../middleware/auth_middleware.php';
require_once __DIR__ . '/../bootstrap.php';

$pdo = getDB();

// Stat counts
$userCount     = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$empCount      = $pdo->query('SELECT COUNT(*) FROM employees')->fetchColumn();

// Latest employees
$latestEmps = $pdo->query(
    'SELECT name, position, created_at FROM employees ORDER BY created_at DESC LIMIT 5'
)->fetchAll();

$pageTitle = 'Dashboard';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="app-wrapper">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-wrapper">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

        <main class="main-content">
            <?= flashAlert() ?>

            <!-- Stat cards -->
            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-xl-4">
                    <div class="stat-card">
                        <div class="stat-icon indigo"><i class="bi bi-people-fill"></i></div>
                        <div>
                            <div class="stat-value"><?= (int)$userCount ?></div>
                            <div class="stat-label">Total Users</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-4">
                    <div class="stat-card">
                        <div class="stat-icon emerald"><i class="bi bi-person-badge-fill"></i></div>
                        <div>
                            <div class="stat-value"><?= (int)$empCount ?></div>
                            <div class="stat-label">Total Employees</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-4">
                    <div class="stat-card">
                        <div class="stat-icon amber"><i class="bi bi-calendar-check-fill"></i></div>
                        <div>
                            <div class="stat-value"><?= date('d') ?></div>
                            <div class="stat-label"><?= date('F Y') ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent employees -->
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <span><i class="bi bi-clock-history me-2 text-accent"></i>Recent Employees</span>
                    <a href="<?= BASE_URL ?>/employees/index.php" class="btn btn-sm btn-outline-secondary">
                        View All
                    </a>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($latestEmps)): ?>
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            No employees yet.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Position</th>
                                        <th>Joined</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($latestEmps as $emp): ?>
                                    <tr>
                                        <td class="fw-600"><?= e($emp['name']) ?></td>
                                        <td><?= e($emp['position']) ?></td>
                                        <td class="text-muted"><?= formatDate($emp['created_at'], 'd M Y') ?></td>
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

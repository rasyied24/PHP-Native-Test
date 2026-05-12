<?php
// ============================================================
// layouts/sidebar.php
// ============================================================
$user = currentUser();
?>
<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <i class="bi bi-grid-3x3-gap-fill"></i>
        <span>PHPAdmin</span>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">Main</div>
        <a href="<?= BASE_URL ?>/dashboard/index.php"
           class="nav-link <?= isActivePage('/dashboard') ?>">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>

        <div class="nav-label mt-3">Management</div>
        <a href="<?= BASE_URL ?>/users/index.php"
           class="nav-link <?= isActivePage('/users') ?>">
            <i class="bi bi-people-fill"></i>
            <span>User Management</span>
        </a>
        <a href="<?= BASE_URL ?>/employees/index.php"
           class="nav-link <?= isActivePage('/employees') ?>">
            <i class="bi bi-person-badge-fill"></i>
            <span>Employee Management</span>
        </a>

        <div class="nav-label mt-3">Account</div>
        <a href="<?= BASE_URL ?>/auth/logout.php"
           class="nav-link text-danger-soft"
           onclick="return confirm('Are you sure you want to logout?')">
            <i class="bi bi-box-arrow-left"></i>
            <span>Logout</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="user-avatar"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
            <div class="user-info">
                <div class="user-name"><?= e($user['name']) ?></div>
                <div class="user-role">Administrator</div>
            </div>
        </div>
    </div>
</aside>

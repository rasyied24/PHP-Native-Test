<?php
// ============================================================
// layouts/navbar.php  –  Top navigation bar
// ============================================================
$user = currentUser();
?>
<header class="topbar">
    <!-- Sidebar toggle (mobile) -->
    <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
        <i class="bi bi-list"></i>
    </button>

    <!-- Page title / breadcrumb -->
    <div class="topbar-title">
        <?= e($pageTitle ?? 'Dashboard') ?>
    </div>

    <!-- Right actions -->
    <div class="topbar-actions ms-auto">
        <div class="dropdown">
            <button class="btn btn-sm d-flex align-items-center gap-2 user-btn"
                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="user-avatar-sm"><?= strtoupper(substr($user['name'], 0, 1)) ?></span>
                <span class="d-none d-md-inline"><?= e($user['name']) ?></span>
                <i class="bi bi-chevron-down small"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                <li><span class="dropdown-item-text small text-muted"><?= e($user['email']) ?></span></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item text-danger" href="<?= BASE_URL ?>/auth/logout.php"
                       onclick="return confirm('Logout?')">
                        <i class="bi bi-box-arrow-left me-2"></i>Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</header>

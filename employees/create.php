<?php
// ============================================================
// employees/create.php  –  Add Employee Form
// ============================================================

require_once __DIR__ . '/../middleware/auth_middleware.php';
require_once __DIR__ . '/../bootstrap.php';

$errors = $_SESSION['form_errors'] ?? [];
$old    = $_SESSION['form_old']    ?? [];
unset($_SESSION['form_errors'], $_SESSION['form_old']);

$pageTitle = 'Add Employee';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="app-wrapper">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-wrapper">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

        <main class="main-content">
            <div class="page-header">
                <div>
                    <h4><i class="bi bi-person-plus-fill me-2 text-accent"></i>Add New Employee</h4>
                    <p>Fill in the employee details below.</p>
                </div>
                <a href="<?= BASE_URL ?>/employees/index.php" class="btn btn-outline-secondary">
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

            <div class="card" style="max-width:620px;">
                <div class="card-header">
                    <i class="bi bi-person-badge-fill me-2"></i>Employee Details
                </div>
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/employees/store.php" method="POST"
                          enctype="multipart/form-data" novalidate>

                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name"
                                   value="<?= e($old['name'] ?? '') ?>"
                                   placeholder="e.g. Budi Santoso" required>
                        </div>

                        <div class="mb-3">
                            <label for="position" class="form-label">Position / Job Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="position" name="position"
                                   value="<?= e($old['position'] ?? '') ?>"
                                   placeholder="e.g. Software Engineer" required>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="phone" name="phone"
                                   value="<?= e($old['phone'] ?? '') ?>"
                                   placeholder="e.g. 081234567890" required>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="address" name="address"
                                      rows="3" placeholder="Full address..." required><?= e($old['address'] ?? '') ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label for="photoInput" class="form-label">
                                Photo
                                <span class="text-muted fw-normal">(JPG/JPEG only, max 300KB)</span>
                            </label>

                            <!-- Preview -->
                            <div class="mb-2">
                                <img id="photoPreview" src="#" alt="Preview"
                                     style="display:none; width:80px; height:80px; object-fit:cover; border-radius:10px; border:2px solid var(--border-color);">
                            </div>

                            <input type="file" class="form-control" id="photoInput" name="photo"
                                   accept=".jpg,.jpeg">
                            <div class="form-text">Only <strong>.jpg / .jpeg</strong> files. Max <strong>300 KB</strong>.</div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-accent">
                                <i class="bi bi-check-lg me-1"></i> Save Employee
                            </button>
                            <a href="<?= BASE_URL ?>/employees/index.php" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

<?php
// ============================================================
// helpers/functions.php  –  General Utility Functions
// ============================================================

/** Safely escape output for HTML context */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/** Redirect to a URL */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/** Return a Bootstrap alert HTML string for a flash message */
function flashAlert(): string
{
    $flash = getFlash();
    if (!$flash) return '';

    $type = match ($flash['type']) {
        'success' => 'success',
        'error'   => 'danger',
        'warning' => 'warning',
        default   => 'info',
    };

    return '<div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">
                <i class="bi bi-' . ($type === 'success' ? 'check-circle' : 'exclamation-triangle') . '-fill me-2"></i>
                ' . e($flash['message']) . '
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>';
}

/** Sanitize a string (trim + strip tags) */
function sanitize(string $value): string
{
    return trim(strip_tags($value));
}

/** Check if the current page URI matches a given path (for active nav links) */
function isActivePage(string $path): string
{
    return str_contains($_SERVER['REQUEST_URI'], $path) ? 'active' : '';
}

/** Format a datetime string into a readable format */
function formatDate(string $datetime, string $format = 'd M Y, H:i'): string
{
    return date($format, strtotime($datetime));
}

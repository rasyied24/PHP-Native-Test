<?php
// ============================================================
// index.php  –  Application Entry Point
// ============================================================

require_once __DIR__ . '/bootstrap.php';

if (isLoggedIn()) {
    redirect(BASE_URL . '/dashboard/index.php');
} else {
    redirect(BASE_URL . '/auth/login.php');
}

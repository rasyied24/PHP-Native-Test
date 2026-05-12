<?php
// ============================================================
// middleware/auth_middleware.php
// Include at the TOP of every protected page.
// ============================================================

require_once __DIR__ . '/../helpers/auth.php';
requireLogin();

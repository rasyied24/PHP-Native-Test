<?php
// bootstrap.php

define('BASE_PATH', rtrim(dirname(__FILE__), '/'));

$scheme   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host     = $_SERVER['HTTP_HOST'] ?? 'localhost';

// ✅ FIX: use DOCUMENT_ROOT + __DIR__ instead of SCRIPT_NAME
$docRoot  = rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']), '/');
$projPath = rtrim(str_replace('\\', '/', BASE_PATH), '/');
$relative = str_replace($docRoot, '', $projPath);   // e.g. /phpapp

define('BASE_URL', $scheme . '://' . $host . $relative);

require_once BASE_PATH . '/config/database.php';
require_once BASE_PATH . '/helpers/auth.php';
require_once BASE_PATH . '/helpers/functions.php';
require_once BASE_PATH . '/helpers/upload.php';
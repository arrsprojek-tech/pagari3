<?php
// =========================
// DATABASE
// =========================
$conn = mysqli_connect("localhost:8111", "root", "", "pagari");
if (!$conn) {
  die("DB Error");
}

// =========================
// SESSION
// =========================
session_start();

// =========================
// PATH CONFIGURATION
// =========================

// URL root project (WAJIB disesuaikan)
define('BASE_URL', '/pagari/');

// Path fisik server
define('ROOT_PATH', $_SERVER['DOCUMENT_ROOT'] . '/pagari/');

// =========================
// HELPER URL
// =========================
function url($path = '')
{
  return BASE_URL . ltrim($path, '/');
}

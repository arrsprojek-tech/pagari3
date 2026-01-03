<?php
$isLoginPage = in_array(
  basename($_SERVER['PHP_SELF']),
  ['login.php', 'register.php']
);

$isLoggedIn = isset($_SESSION['user_id']);
?>


<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>PAGARI</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<header class="topbar">
  <div class="brand">PAGARI <span>BETA 0.0.1</span></div>

  <?php if ($isLoggedIn && !$isLoginPage): ?>
    <a href="logout.php" class="btn-logout">Keluar</a>
  <?php endif; ?>
</header>

<?php include "inc/config.php"; ?>
<?php include "inc/header.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login | Pagari</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="<?= url('style.css'); ?>">
</head>
<body>

<div class="auth-wrapper">
  <div class="auth-card">

    <h2>Login</h2>
    <p class="text-sm text-gray-500 mb-4" style="text-align:center;">
      Silakan masuk untuk melanjutkan
    </p>

    <?php if (!empty($_SESSION['error'])): ?>
      <div class="alert error">
        <?= $_SESSION['error']; unset($_SESSION['error']); ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="<?= url('process/login_process.php'); ?>" class="space-y-4">

      <div>
        <label class="text-sm font-medium">Email</label>
        <input
          type="email"
          name="email"
          class="input w-full"
          placeholder="email@example.com"
          required>
      </div>

      <div>
        <label class="text-sm font-medium">Password</label>
        <input
          type="password"
          name="password"
          class="input w-full"
          placeholder="••••••••"
          required>
      </div>

      <button type="submit" class="btn-primary w-full">
        Login
      </button>
    </form>

    <p class="text-sm text-center mt-4">
      Belum punya akun?
      <a href="<?= url('register.php'); ?>" class="text-green-600 font-semibold">
        Daftar
      </a>
    </p>

  </div>
</div>

</body>
</html>

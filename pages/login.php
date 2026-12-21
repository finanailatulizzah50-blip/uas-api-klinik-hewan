<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | Klinik Hewan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/style.css?v=pink20261221" rel="stylesheet">
</head>
<body class="login-page">
  <main class="login-card card shadow-sm">
    <div class="card-body p-4 p-md-5">
      <div class="brand mb-4"><span class="brand-mark">KH</span><div><strong>Klinik Hewan</strong><small>Sistem Petugas</small></div></div>
      <h1 class="h4 mb-2">Masuk ke aplikasi</h1>
      <p class="text-muted mb-4">Gunakan akun petugas klinik.</p>
      <div id="alert"></div>
      <form id="login-form">
        <div class="mb-3">
          <label class="form-label" for="username">Nama pengguna</label>
          <input class="form-control" id="username" name="username" minlength="3" maxlength="50" autocomplete="username" required>
        </div>
        <div class="mb-4">
          <label class="form-label" for="password">Kata sandi</label>
          <input class="form-control" id="password" name="password" type="password" minlength="8" autocomplete="current-password" required>
        </div>
        <button class="btn btn-primary w-100" type="submit">Masuk</button>
      </form>
    </div>
  </main>
  <script src="../assets/js/api.js"></script>
  <script>
    document.getElementById('login-form').addEventListener('submit', async (event) => {
      event.preventDefault();
      const button = event.currentTarget.querySelector('button[type="submit"]');
      button.disabled = true;
      try {
        const result = await apiRequest('auth/login', {
          method: 'POST',
          body: {
            username: document.getElementById('username').value,
            password: document.getElementById('password').value
          }
        });
        showAlert('alert', result.message, 'success');
        window.location.href = 'dashboard.php';
      } catch (error) {
        showAlert('alert', error.message || 'Login gagal.', 'danger');
      } finally {
        button.disabled = false;
      }
    });
  </script>
</body>
</html>

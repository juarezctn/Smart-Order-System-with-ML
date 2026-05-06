<?php
// login.php
require_once 'classes/Auth.php';
$auth = new Auth();

if ($auth->isLoggedIn()) {
    header('Location: dashboard.php'); exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    if ($u && $p) {
        if ($auth->login($u, $p)) {
            header('Location: dashboard.php'); exit;
        } else {
            $error = 'Invalid username or password.';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — Ju, Cape?</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <style>
    :root {
      --cafe-brown:   #3B1F0E;
      --cafe-caramel: #C8824A;
      --cafe-cream:   #F9F3EC;
      --cafe-latte:   #D4A76A;
    }
    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--cafe-cream);
      min-height: 100vh;
      display: flex; align-items: center; justify-content: center;
    }
    .login-wrap {
      display: grid; grid-template-columns: 1fr 1fr;
      background: #fff; border-radius: 20px;
      box-shadow: 0 20px 60px rgba(59,31,14,.15);
      overflow: hidden; max-width: 820px; width: 100%;
    }
    .login-brand {
      background: var(--cafe-brown);
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      padding: 48px 36px; text-align: center;
    }
    .login-brand .cup-icon { font-size: 4rem; color: var(--cafe-latte); margin-bottom: 20px; }
    .login-brand h1 {
      font-family: 'Playfair Display', serif;
      color: var(--cafe-latte); font-size: 2rem; margin-bottom: 8px;
    }
    .login-brand p { color: rgba(255,255,255,.5); font-size: .85rem; line-height: 1.6; }
    .login-form-side { padding: 48px 40px; }
    .login-form-side h2 {
      font-family: 'Playfair Display', serif;
      color: var(--cafe-brown); margin-bottom: 6px;
    }
    .login-form-side .subtitle { color: #9a8070; font-size: .87rem; margin-bottom: 32px; }
    .form-label { font-weight: 500; font-size: .85rem; color: var(--cafe-brown); }
    .form-control {
      border-color: #ddd0c4; border-radius: 8px;
      padding: 10px 14px; transition: border-color .2s, box-shadow .2s;
    }
    .form-control:focus {
      border-color: var(--cafe-caramel);
      box-shadow: 0 0 0 3px rgba(200,130,74,.15);
    }
    .btn-login {
      width: 100%; padding: 12px;
      background: var(--cafe-brown); color: var(--cafe-latte);
      border: none; border-radius: 10px; font-weight: 600;
      font-size: 1rem; font-family: 'DM Sans', sans-serif;
      transition: background .2s;
    }
    .btn-login:hover { background: var(--cafe-caramel); color: #fff; }
    .demo-hint {
      background: #FFF8F0; border: 1px solid #ecddd0;
      border-radius: 10px; padding: 12px 16px;
      font-size: .8rem; color: #7a6050; margin-top: 20px;
    }
    .demo-hint strong { color: var(--cafe-brown); }
    @media (max-width: 640px) {
      .login-wrap { grid-template-columns: 1fr; }
      .login-brand { padding: 32px; }
    }
  </style>
</head>
<body>
<div class="login-wrap">
  <!-- Brand side -->
  <div class="login-brand">
    <div class="cup-icon"><i class="bi bi-cup-hot-fill"></i></div>
    <h1>Ju, Cape?</h1>
    <p>Ano,<br>tara?</p>
    <div style="margin-top:32px; display:flex; gap:16px; color:rgba(255,255,255,.3); font-size:1.5rem;">
      <i class="bi bi-people-fill"></i>
      <i class="bi bi-bag-check-fill"></i>
      <i class="bi bi-bar-chart-fill"></i>
    </div>
  </div>

  <!-- Form side -->
  <div class="login-form-side">
    <h2>Welcome back</h2>
    <p class="subtitle">Sign in to your staff account to continue</p>

    <?php if ($error): ?>
      <div class="alert alert-danger py-2 mb-3" style="border-radius:8px;font-size:.85rem;">
        <i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" novalidate>
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control"
               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
               placeholder="Enter username" autocomplete="username" required>
      </div>
      <div class="mb-4">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control"
               placeholder="Enter password" autocomplete="current-password" required>
      </div>
      <button type="submit" class="btn-login">
        <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
      </button>
    </form>

    <div class="demo-hint">
      <strong>Demo credentials:</strong><br>
      Admin: <code>admin</code> / <code>password</code><br>
      Staff: <code>barista01</code> / <code>password</code>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

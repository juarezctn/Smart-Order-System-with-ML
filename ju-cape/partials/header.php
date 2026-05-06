<?php
// partials/header.php
// Usage: include with $pageTitle set
if (!isset($pageTitle)) $pageTitle = 'Ju, Cape?';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?> — Ju, Cape?</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <style>
    :root {
      --cafe-brown:  #3B1F0E;
      --cafe-caramel:#C8824A;
      --cafe-cream:  #F9F3EC;
      --cafe-latte:  #D4A76A;
      --cafe-espresso:#1A0A02;
      --cafe-foam:   #FFF8F0;
      --sidebar-w:   260px;
    }
    * { box-sizing: border-box; }
    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--cafe-cream);
      color: var(--cafe-espresso);
      min-height: 100vh;
    }
    /* ── SIDEBAR ── */
    .sidebar {
      position: fixed; top: 0; left: 0;
      width: var(--sidebar-w); height: 100vh;
      background: var(--cafe-brown);
      display: flex; flex-direction: column;
      z-index: 1000; overflow-y: auto;
    }
    .sidebar-brand {
      padding: 28px 20px 20px;
      border-bottom: 1px solid rgba(255,255,255,.1);
    }
    .sidebar-brand .logo-text {
      font-family: 'Playfair Display', serif;
      font-size: 1.6rem; font-weight: 700;
      color: var(--cafe-latte);
      line-height: 1;
    }
    .sidebar-brand .logo-sub {
      font-size: .7rem; letter-spacing: .15em;
      text-transform: uppercase; color: rgba(255,255,255,.45);
      margin-top: 4px;
    }
    .sidebar-user {
      padding: 16px 20px;
      background: rgba(0,0,0,.2);
      margin: 16px 12px;
      border-radius: 10px;
    }
    .sidebar-user .name { font-weight: 500; color: #fff; font-size: .9rem; }
    .sidebar-user .role-badge {
      font-size: .65rem; letter-spacing: .1em; text-transform: uppercase;
      background: var(--cafe-caramel); color: #fff;
      padding: 2px 8px; border-radius: 20px;
    }
    .nav-section {
      padding: 6px 12px 2px;
      font-size: .62rem; letter-spacing: .15em; text-transform: uppercase;
      color: rgba(255,255,255,.3); font-weight: 500;
    }
    .sidebar-nav a {
      display: flex; align-items: center; gap: 10px;
      padding: 10px 20px; color: rgba(255,255,255,.7);
      text-decoration: none; font-size: .88rem; font-weight: 400;
      transition: all .2s; border-left: 3px solid transparent;
    }
    .sidebar-nav a:hover, .sidebar-nav a.active {
      color: var(--cafe-latte);
      background: rgba(255,255,255,.06);
      border-left-color: var(--cafe-caramel);
    }
    .sidebar-nav a i { font-size: 1.05rem; width: 20px; text-align: center; }
    .sidebar-footer {
      margin-top: auto; padding: 16px 20px;
      border-top: 1px solid rgba(255,255,255,.1);
    }
    .sidebar-footer a {
      display: flex; align-items: center; gap: 8px;
      color: rgba(255,255,255,.5); font-size: .85rem; text-decoration: none;
    }
    .sidebar-footer a:hover { color: #e57373; }
    /* ── MAIN ── */
    .main-content {
      margin-left: var(--sidebar-w);
      min-height: 100vh;
      padding: 0;
    }
    .top-bar {
      background: #fff;
      border-bottom: 1px solid #e8ddd3;
      padding: 14px 32px;
      display: flex; align-items: center; justify-content: space-between;
      position: sticky; top: 0; z-index: 100;
    }
    .top-bar .page-title {
      font-family: 'Playfair Display', serif;
      font-size: 1.3rem; font-weight: 600;
      color: var(--cafe-brown);
    }
    .content-area { padding: 28px 32px; }
    /* ── CARDS ── */
    .stat-card {
      background: #fff; border-radius: 14px;
      padding: 22px 24px; border: 1px solid #ecddd0;
      transition: transform .2s, box-shadow .2s;
    }
    .stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(59,31,14,.1); }
    .stat-card .stat-icon {
      width: 48px; height: 48px; border-radius: 12px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.3rem; margin-bottom: 12px;
    }
    .stat-card .stat-value {
      font-family: 'Playfair Display', serif;
      font-size: 1.8rem; font-weight: 700; color: var(--cafe-brown);
    }
    .stat-card .stat-label { font-size: .8rem; color: #9a8070; font-weight: 500; }
    /* ── TABLES ── */
    .cafe-table { border-radius: 12px; overflow: hidden; background: #fff; }
    .cafe-table .table { margin: 0; }
    .cafe-table .table thead th {
      background: var(--cafe-brown); color: var(--cafe-latte);
      font-size: .75rem; font-weight: 500; letter-spacing: .08em;
      text-transform: uppercase; border: none; padding: 14px 16px;
    }
    .cafe-table .table tbody td { padding: 12px 16px; border-color: #f0e8e0; vertical-align: middle; }
    .cafe-table .table tbody tr:hover { background: var(--cafe-foam); }
    /* ── BADGES ── */
    .badge-pending   { background: #FFF3CD; color: #856404; }
    .badge-completed { background: #D1E7DD; color: #0A3622; }
    .badge-cancelled { background: #F8D7DA; color: #842029; }
    .status-badge {
      display: inline-block; padding: 3px 10px; border-radius: 20px;
      font-size: .72rem; font-weight: 500; text-transform: capitalize;
    }
    /* ── BUTTONS ── */
    .btn-cafe {
      background: var(--cafe-brown); color: var(--cafe-latte);
      border: none; font-weight: 500; border-radius: 8px;
      padding: 8px 18px; transition: all .2s;
    }
    .btn-cafe:hover { background: var(--cafe-caramel); color: #fff; }
    .btn-cafe-outline {
      border: 1.5px solid var(--cafe-caramel); color: var(--cafe-brown);
      background: transparent; border-radius: 8px; font-weight: 500;
      padding: 7px 17px; transition: all .2s;
    }
    .btn-cafe-outline:hover { background: var(--cafe-caramel); color: #fff; }
    /* ── FORMS ── */
    .cafe-card {
      background: #fff; border-radius: 14px;
      border: 1px solid #ecddd0; padding: 24px;
    }
    .form-label { font-weight: 500; font-size: .85rem; color: var(--cafe-brown); }
    .form-control, .form-select {
      border-color: #ddd0c4; border-radius: 8px;
      padding: 9px 14px; font-size: .9rem;
    }
    .form-control:focus, .form-select:focus {
      border-color: var(--cafe-caramel);
      box-shadow: 0 0 0 3px rgba(200,130,74,.15);
    }
    /* ── ALERTS ── */
    .alert { border-radius: 10px; border: none; font-size: .88rem; }
    /* ── CATEGORY CHIP ── */
    .cat-chip {
      display: inline-block; padding: 2px 10px; border-radius: 20px;
      font-size: .72rem; font-weight: 500;
      background: #f0e8e0; color: var(--cafe-brown);
    }
  </style>
</head>
<body>

<!-- ===== SIDEBAR ===== -->
<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="logo-text">Ju, Cape?</div>
    <div class="logo-sub">Cafe Order Management</div>
  </div>

  <?php
  $auth = new Auth();
  $cu   = $auth->currentUser();
  ?>
  <div class="sidebar-user">
    <div class="d-flex align-items-center gap-2 mb-1">
      <i class="bi bi-person-circle text-white" style="font-size:1.3rem"></i>
      <span class="name"><?= htmlspecialchars($cu['full_name']) ?></span>
    </div>
    <span class="role-badge"><?= htmlspecialchars($cu['role']) ?></span>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-section">Main</div>
    <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>">
      <i class="bi bi-grid-1x2"></i> Dashboard
    </a>

    <div class="nav-section mt-2">Manage</div>
    <a href="customers.php" class="<?= basename($_SERVER['PHP_SELF']) === 'customers.php' ? 'active' : '' ?>">
      <i class="bi bi-people"></i> Customers
    </a>
    <a href="menu.php" class="<?= basename($_SERVER['PHP_SELF']) === 'menu.php' ? 'active' : '' ?>">
      <i class="bi bi-cup-hot"></i> Menu Items
    </a>
    <a href="orders.php" class="<?= basename($_SERVER['PHP_SELF']) === 'orders.php' ? 'active' : '' ?>">
      <i class="bi bi-bag-check"></i> Orders
    </a>

    <div class="nav-section mt-2">Reports</div>
    <a href="reports.php" class="<?= basename($_SERVER['PHP_SELF']) === 'reports.php' ? 'active' : '' ?>">
      <i class="bi bi-bar-chart-line"></i> Reports
    </a>

    <a href="ml_dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) === 'ml_dashboard.php' ? 'active' : '' ?>">
  <i class="bi bi-cpu"></i> ML Dashboard
   </a>

    <?php if ($cu['role'] === 'admin'): ?>
    <div class="nav-section mt-2">Admin</div>
    <a href="users.php" class="<?= basename($_SERVER['PHP_SELF']) === 'users.php' ? 'active' : '' ?>">
      <i class="bi bi-shield-person"></i> Staff Accounts
    </a>
    <?php endif; ?>

    <div class="nav-section mt-2">Info</div>
    <a href="about.php" class="<?= basename($_SERVER['PHP_SELF']) === 'about.php' ? 'active' : '' ?>">
      <i class="bi bi-info-circle"></i> About
    </a>
    <a href="developers.php" class="<?= basename($_SERVER['PHP_SELF']) === 'developers.php' ? 'active' : '' ?>">
      <i class="bi bi-code-slash"></i> Developers
    </a>
  </nav>

  <div class="sidebar-footer">
    <a href="logout.php"><i class="bi bi-box-arrow-left"></i> Sign Out</a>
  </div>
</aside>

<!-- ===== MAIN ===== -->
<main class="main-content">
  <div class="top-bar">
    <span class="page-title"><?= htmlspecialchars($pageTitle) ?></span>
    <span style="font-size:.8rem; color:#9a8070;">
      <i class="bi bi-clock me-1"></i><?= date('l, F j, Y') ?>
    </span>
  </div>
  <div class="content-area">

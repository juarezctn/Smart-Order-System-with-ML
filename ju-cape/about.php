<?php
// about.php
require_once 'classes/Auth.php';
$auth = new Auth();
$auth->requireLogin();
$pageTitle = 'About';
include 'partials/header.php';
?>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="cafe-card mb-3">
      <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px;">
        <div style="width:60px;height:60px;background:var(--cafe-brown);border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:1.8rem;color:var(--cafe-latte);">
          <i class="bi bi-cup-hot-fill"></i>
        </div>
        <div>
          <h4 style="font-family:'Playfair Display',serif;margin:0;">Ju, Cape?</h4>
          <div style="font-size:.8rem;color:#9a8070;">Smart Order Management System</div>
        </div>
      </div>
      <p style="color:#5a4030;line-height:1.7;">
        <strong>Ju, Cape?</strong> is a web-based order management system developed for ITEL 203 – Web Systems and Technologies. 
        It was designed to solve common problems in small cafe businesses: lost customer records, difficulty tracking orders, 
        and lack of accountability for who handled each transaction.
      </p>
      <p style="color:#5a4030;line-height:1.7;">
        The system allows staff to manage customer information, place and track orders, and monitor all transactions 
        with clear attribution to the logged-in user who processed them.
      </p>
    </div>

    <div class="cafe-card">
      <h6 style="font-family:'Playfair Display',serif;margin-bottom:16px;">Problems Solved</h6>
      <?php
      $problems = [
        ['icon'=>'bi-archive','title'=>'Lost Customer Records','desc'=>'All customers are stored in a relational database and can be retrieved anytime.'],
        ['icon'=>'bi-bag-x','title'=>'Order Tracking Confusion','desc'=>'Every order is logged with status tracking (Pending / Completed / Cancelled).'],
        ['icon'=>'bi-person-badge','title'=>'No Staff Accountability','desc'=>'Each order records which logged-in staff member created it using session-based auth.'],
      ];
      foreach ($problems as $p): ?>
        <div style="display:flex;gap:14px;margin-bottom:16px;">
          <div style="width:40px;height:40px;background:#f0e8e0;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="bi <?= $p['icon'] ?>" style="color:var(--cafe-caramel);"></i>
          </div>
          <div>
            <div style="font-weight:600;font-size:.88rem;"><?= $p['title'] ?></div>
            <div style="font-size:.82rem;color:#7a6050;"><?= $p['desc'] ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="cafe-card mb-3">
      <h6 style="font-family:'Playfair Display',serif;margin-bottom:16px;">Technologies Used</h6>
      <?php
      $techs = [
        ['PHP (OOP)','Back-end logic with classes & methods','bi-filetype-php','#8892BF'],
        ['MySQL','Relational database with JOIN queries','bi-database','#00758F'],
        ['Bootstrap 5','Responsive UI components','bi-bootstrap','#7952B3'],
        ['HTML & CSS','Structure and custom styling','bi-code-slash','#E34F26'],
        ['XAMPP','Local development environment','bi-server','#FB7A24'],
        ['GitHub','Version control & collaboration','bi-github','#24292E'],
      ];
      foreach ($techs as [$name, $desc, $icon, $color]): ?>
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
          <i class="bi <?= $icon ?>" style="font-size:1.3rem;color:<?= $color ?>;width:28px;text-align:center;"></i>
          <div>
            <div style="font-weight:600;font-size:.85rem;"><?= $name ?></div>
            <div style="font-size:.75rem;color:#9a8070;"><?= $desc ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="cafe-card">
      <h6 style="font-family:'Playfair Display',serif;margin-bottom:12px;">Database Schema</h6>
      <div style="font-size:.8rem;font-family:monospace;background:#1A0A02;color:#D4A76A;padding:16px;border-radius:10px;line-height:1.8;">
        users (id, username, password,<br>
        &nbsp;&nbsp;full_name, role)<br>
        &nbsp;&nbsp;↓ 1:M<br>
        customers (id, name, email,<br>
        &nbsp;&nbsp;phone, <span style="color:#C8824A;">created_by→users</span>)<br>
        &nbsp;&nbsp;↓ 1:M<br>
        orders (id, <span style="color:#C8824A;">customer_id→customers</span>,<br>
        &nbsp;&nbsp;<span style="color:#C8824A;">menu_item_id→menu_items</span>,<br>
        &nbsp;&nbsp;quantity, total_price, status,<br>
        &nbsp;&nbsp;<span style="color:#C8824A;">created_by→users</span>)<br><br>
        menu_items (id, name, category,<br>
        &nbsp;&nbsp;price, description, is_available)
      </div>
    </div>
  </div>
</div>

<?php include 'partials/footer.php'; ?>

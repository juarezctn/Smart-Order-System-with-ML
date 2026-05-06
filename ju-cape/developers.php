<?php
// developers.php
require_once 'classes/Auth.php';
$auth = new Auth();
$auth->requireLogin();
$pageTitle = 'Developers';
include 'partials/header.php';
?>

<div class="row g-4 justify-content-center">
  <div class="col-12 text-center mb-2">
    <h4 style="font-family:'Playfair Display',serif;color:var(--cafe-brown);">Meet the Team</h4>
    <p style="color:#9a8070;font-size:.9rem;">ITEL 203 – Web Systems and Technologies | Group Performance Task #3</p>
  </div>

  <?php
  $devs = [
    [
      'name'  => 'Christian Juarez',
      'role'  => 'Full-Stack Lead',
      'tasks' => ['Database design & SQL','OOP class architecture','Auth system (login/logout)'],
      'photo' => 'assets/juarez.png',
      'icon'  => 'bi-person-workspace',
      'color' => '#C8824A',
    ],
    [
      'name'  => 'Ricci Camua',
      'role'  => 'Back-End Developer',
      'tasks' => ['CRUD operations','Order & Customer logic','JOIN queries & Reports'],
      'photo' => 'assets/camua.png',
      'icon'  => 'bi-server',
      'color' => '#388E3C',
    ],
    [
      'name'  => 'Milarnie Penaloza',
      'role'  => 'Front-End Developer',
      'tasks' => ['UI/UX design (Bootstrap)','Page layouts & styling','Deployment (InfinityFree)'],
      'photo' => 'assets/penaloza.jpg',
      'icon'  => 'bi-palette',
      'color' => '#1565C0',
    ],
  ];
  foreach ($devs as $dev): ?>
  <div class="col-md-4">
    <div class="cafe-card text-center" style="border-top: 4px solid <?= $dev['color'] ?>;">
      <div style="width:72px;height:72px;background:<?= $dev['color'] ?>22;border-radius:50%;
                  display:flex;align-items:center;justify-content:center;margin:0 auto 16px;
                  font-size:2rem;color:<?= $dev['color'] ?>;overflow:hidden;">
        <?php if (!empty($dev['photo']) && file_exists($dev['photo'])): ?>
          <img src="<?= $dev['photo'] ?>" alt="<?= $dev['name'] ?>" style="width:100%;height:100%;object-fit:cover;">
        <?php else: ?>
          <i class="bi <?= $dev['icon'] ?>"></i>
        <?php endif; ?>
      </div>
      <h5 style="font-family:'Playfair Display',serif;margin-bottom:4px;"><?= $dev['name'] ?></h5>
      <div style="font-size:.78rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;
                  color:<?= $dev['color'] ?>;margin-bottom:16px;"><?= $dev['role'] ?></div>
      <ul style="list-style:none;padding:0;margin:0;text-align:left;">
        <?php foreach ($dev['tasks'] as $t): ?>
          <li style="font-size:.83rem;color:#5a4030;padding:5px 0;border-bottom:1px solid #f0e8e0;
                     display:flex;align-items:center;gap:8px;">
            <i class="bi bi-check2" style="color:<?= $dev['color'] ?>;"></i> <?= $t ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div class="cafe-card mt-4" style="background:var(--cafe-brown);">
  <div class="row align-items-center">
    <div class="col-md-8">
      <h6 style="font-family:'Playfair Display',serif;color:var(--cafe-latte);margin-bottom:6px;">Project Information</h6>
      <div style="font-size:.83rem;color:rgba(255,255,255,.6);line-height:1.8;">
        <strong style="color:rgba(255,255,255,.8);">Subject:</strong> ITEL 203 – Web Systems and Technologies<br>
        <strong style="color:rgba(255,255,255,.8);">Task:</strong> Group Performance Task #3 – Secure OOP PHP Web Application with Relational Database<br>
        <strong style="color:rgba(255,255,255,.8);">System:</strong> Smart Order Management System — <em>Ju, Cape? Ano, Tara?</em>
      </div>
    </div>
    <div class="col-md-4 text-center mt-3 mt-md-0">
      <div style="font-family:'Playfair Display',serif;font-size:2.5rem;color:var(--cafe-latte);">
        <i class="bi bi-cup-hot-fill"></i>
      </div>
      <div style="color:rgba(255,255,255,.4);font-size:.75rem;margin-top:4px;">Ju, Cape? &copy; <?= date('Y') ?></div>
    </div>
  </div>
</div>

<?php include 'partials/footer.php'; ?>

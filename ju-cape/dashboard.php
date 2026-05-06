<?php
// dashboard.php
require_once 'classes/Auth.php';
require_once 'classes/Customer.php';
require_once 'classes/MenuItem.php';
require_once 'classes/Order.php';

$auth = new Auth();
$auth->requireLogin();
$cu = $auth->currentUser();

$customerModel  = new Customer();
$menuModel      = new MenuItem();
$orderModel     = new Order();

$totalCustomers  = $customerModel->count();
$totalMenuItems  = $menuModel->count();
$totalOrders     = $orderModel->count();
$todayRevenue    = $orderModel->todayRevenue();
$totalRevenue    = $orderModel->totalRevenue();
$recentOrders    = $orderModel->recentOrders(6);
$salesByCategory = $orderModel->salesByCategory();

$pageTitle = 'Dashboard';
include 'partials/header.php';
?>

<!-- Stats Row -->
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#FFF3E0;">
        <i class="bi bi-people-fill" style="color:#C8824A;"></i>
      </div>
      <div class="stat-value"><?= $totalCustomers ?></div>
      <div class="stat-label">Total Customers</div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#E8F5E9;">
        <i class="bi bi-cup-hot-fill" style="color:#388E3C;"></i>
      </div>
      <div class="stat-value"><?= $totalMenuItems ?></div>
      <div class="stat-label">Menu Items Available</div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#E3F2FD;">
        <i class="bi bi-bag-check-fill" style="color:#1565C0;"></i>
      </div>
      <div class="stat-value"><?= $totalOrders ?></div>
      <div class="stat-label">Total Orders</div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#FCE4EC;">
        <i class="bi bi-cash-coin" style="color:#AD1457;"></i>
      </div>
      <div class="stat-value">₱<?= number_format($todayRevenue, 0) ?></div>
      <div class="stat-label">Today's Revenue</div>
    </div>
  </div>
</div>

<div class="row g-3">
  <!-- Recent Orders -->
  <div class="col-lg-8">
    <div class="cafe-card">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <h6 class="mb-0" style="font-family:'Playfair Display',serif;font-size:1rem;">Recent Orders</h6>
        <a href="orders.php" class="btn-cafe-outline btn btn-sm">View All</a>
      </div>
      <div class="table-responsive">
        <table class="table table-hover" style="font-size:.85rem;">
          <thead style="background:#f9f3ec;">
            <tr>
              <th style="color:#9a8070;font-weight:500;">Order</th>
              <th style="color:#9a8070;font-weight:500;">Customer</th>
              <th style="color:#9a8070;font-weight:500;">Item</th>
              <th style="color:#9a8070;font-weight:500;">Amount</th>
              <th style="color:#9a8070;font-weight:500;">Status</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($recentOrders as $o): ?>
            <tr>
              <td><span style="color:#9a8070;font-size:.8rem;">#<?= str_pad($o['id'],4,'0',STR_PAD_LEFT) ?></span></td>
              <td><?= htmlspecialchars($o['customer_name']) ?></td>
              <td><?= htmlspecialchars($o['menu_item_name']) ?></td>
              <td>₱<?= number_format($o['total_price'],2) ?></td>
              <td>
                <span class="status-badge badge-<?= $o['status'] ?>">
                  <?= ucfirst($o['status']) ?>
                </span>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($recentOrders)): ?>
            <tr><td colspan="5" class="text-center text-muted py-4">No orders yet.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Sales Summary -->
  <div class="col-lg-4">
    <div class="cafe-card mb-3">
      <h6 class="mb-3" style="font-family:'Playfair Display',serif;font-size:1rem;">Sales by Category</h6>
      <?php foreach ($salesByCategory as $cat): ?>
        <div class="d-flex justify-content-between align-items-center mb-2">
          <span class="cat-chip"><?= htmlspecialchars($cat['category']) ?></span>
          <div class="text-end">
            <div style="font-weight:600;font-size:.9rem;">₱<?= number_format($cat['total_sales'],2) ?></div>
            <div style="font-size:.72rem;color:#9a8070;"><?= $cat['total_orders'] ?> orders</div>
          </div>
        </div>
      <?php endforeach; ?>
      <?php if (empty($salesByCategory)): ?>
        <p class="text-muted text-center py-3" style="font-size:.85rem;">No completed orders yet.</p>
      <?php endif; ?>
    </div>

    <div class="cafe-card" style="background:var(--cafe-brown);border-color:var(--cafe-brown);">
      <div style="color:rgba(255,255,255,.6);font-size:.75rem;text-transform:uppercase;letter-spacing:.1em;margin-bottom:4px;">Total Revenue</div>
      <div style="font-family:'Playfair Display',serif;font-size:2rem;color:var(--cafe-latte);font-weight:700;">
        ₱<?= number_format($totalRevenue,2) ?>
      </div>
      <div style="color:rgba(255,255,255,.4);font-size:.78rem;">from completed orders</div>
    </div>
  </div>
</div>

<?php include 'partials/footer.php'; ?>

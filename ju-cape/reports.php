<?php
// reports.php
require_once 'classes/Auth.php';
require_once 'classes/Order.php';

$auth = new Auth();
$auth->requireLogin();

$orderModel = new Order();
$orders     = $orderModel->getAllWithDetails();
$salesByCat = $orderModel->salesByCategory();
$total      = $orderModel->totalRevenue();

$pageTitle = 'Reports';
include 'partials/header.php';
?>

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="cafe-card" style="background:var(--cafe-brown);">
      <div style="color:rgba(255,255,255,.5);font-size:.72rem;text-transform:uppercase;letter-spacing:.1em;">Total Revenue</div>
      <div style="font-family:'Playfair Display',serif;font-size:2rem;color:var(--cafe-latte);font-weight:700;">₱<?= number_format($total,2) ?></div>
      <div style="color:rgba(255,255,255,.4);font-size:.78rem;">completed orders only</div>
    </div>
  </div>
  <div class="col-md-8">
    <div class="cafe-card">
      <h6 style="font-family:'Playfair Display',serif;margin-bottom:16px;">Revenue by Category</h6>
      <?php
      $catTotal = array_sum(array_column($salesByCat, 'total_sales')) ?: 1;
      foreach ($salesByCat as $cat):
        $pct = round($cat['total_sales'] / $catTotal * 100);
      ?>
        <div class="mb-2">
          <div class="d-flex justify-content-between mb-1">
            <span style="font-size:.83rem;font-weight:500;"><?= htmlspecialchars($cat['category']) ?></span>
            <span style="font-size:.83rem;">₱<?= number_format($cat['total_sales'],2) ?> <span style="color:#9a8070;">(<?= $pct ?>%)</span></span>
          </div>
          <div style="background:#f0e8e0;border-radius:6px;height:8px;">
            <div style="background:var(--cafe-caramel);width:<?= $pct ?>%;height:8px;border-radius:6px;transition:width .6s;"></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- Full JOIN Table -->
<div class="cafe-card mb-2">
  <h6 style="font-family:'Playfair Display',serif;margin-bottom:4px;">Full Transaction Report</h6>
  <p style="font-size:.78rem;color:#9a8070;margin-bottom:16px;">
    Showing all orders joined with customer data, menu items, and staff information.
  </p>
  <div class="table-responsive">
    <table class="table" style="font-size:.82rem;">
      <thead style="background:var(--cafe-brown);">
        <tr>
          <th style="color:var(--cafe-latte);font-weight:500;padding:12px 14px;">Order ID</th>
          <th style="color:var(--cafe-latte);font-weight:500;padding:12px 14px;">Customer Name</th>
          <th style="color:var(--cafe-latte);font-weight:500;padding:12px 14px;">Product</th>
          <th style="color:var(--cafe-latte);font-weight:500;padding:12px 14px;">Category</th>
          <th style="color:var(--cafe-latte);font-weight:500;padding:12px 14px;">Qty</th>
          <th style="color:var(--cafe-latte);font-weight:500;padding:12px 14px;">Unit Price</th>
          <th style="color:var(--cafe-latte);font-weight:500;padding:12px 14px;">Total</th>
          <th style="color:var(--cafe-latte);font-weight:500;padding:12px 14px;">Status</th>
          <th style="color:var(--cafe-latte);font-weight:500;padding:12px 14px;">Created By</th>
          <th style="color:var(--cafe-latte);font-weight:500;padding:12px 14px;">Date</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($orders)): ?>
        <tr><td colspan="10" class="text-center text-muted py-5">No transaction data yet.</td></tr>
      <?php endif; ?>
      <?php foreach ($orders as $o): ?>
        <tr style="<?= $o['status']==='completed' ? 'background:#fafffa' : ($o['status']==='cancelled' ? 'background:#fff8f8' : '') ?>">
          <td><strong style="color:var(--cafe-caramel);">#<?= str_pad($o['id'],4,'0',STR_PAD_LEFT) ?></strong></td>
          <td><?= htmlspecialchars($o['customer_name']) ?></td>
          <td><?= htmlspecialchars($o['menu_item_name']) ?></td>
          <td><span class="cat-chip"><?= htmlspecialchars($o['category']) ?></span></td>
          <td><?= $o['quantity'] ?></td>
          <td>₱<?= number_format($o['unit_price'],2) ?></td>
          <td><strong>₱<?= number_format($o['total_price'],2) ?></strong></td>
          <td><span class="status-badge badge-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
          <td>
            <i class="bi bi-person-fill" style="color:var(--cafe-caramel);"></i>
            <?= htmlspecialchars($o['created_by_name']) ?>
            <div style="font-size:.7rem;color:#9a8070;">@<?= htmlspecialchars($o['created_by_user']) ?></div>
          </td>
          <td style="color:#9a8070;"><?= date('M d, Y<br>h:i A', strtotime($o['created_at'])) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<p style="font-size:.72rem;color:#bbb;margin-top:4px;">
  SQL: <code>SELECT o.*, c.name, m.name, m.category, m.price, u.full_name FROM orders o JOIN customers c ON o.customer_id=c.id JOIN menu_items m ON o.menu_item_id=m.id JOIN users u ON o.created_by=u.id</code>
</p>

<?php include 'partials/footer.php'; ?>

<?php
// ml_dashboard.php
require_once 'classes/Auth.php';
require_once 'classes/MLModel.php';

$auth = new Auth();
$auth->requireLogin();

$ml = new MLModel();

$classifications  = $ml->classifyCustomers();
$predictions      = $ml->predict();
$clusters         = $ml->trainModel();
$recommendations  = $ml->getRecommendations();
$staffInsights    = $ml->staffPerformance();
$topCustomers     = $ml->topCustomers(3);

$pageTitle = 'ML Dashboard';
include 'partials/header.php';
?>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
  <?php
  $freqCount  = count(array_filter($classifications, fn($c) => $c['label'] === 'Frequent Buyer'));
  $likelyCount = count(array_filter($predictions,    fn($p) => $p['verdict'] === 'Very Likely'));
  $highCount  = count(array_filter($clusters,        fn($cl) => $cl['cluster_label'] === 'High Value'));
  ?>
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#D1E7DD;"><i class="bi bi-star-fill" style="color:#0A3622;"></i></div>
      <div class="stat-value"><?= $freqCount ?></div>
      <div class="stat-label">Frequent Buyers</div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#FFF3CD;"><i class="bi bi-graph-up-arrow" style="color:#856404;"></i></div>
      <div class="stat-value"><?= $likelyCount ?></div>
      <div class="stat-label">Likely to Reorder</div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#D1E7DD;"><i class="bi bi-gem" style="color:#0A3622;"></i></div>
      <div class="stat-value"><?= $highCount ?></div>
      <div class="stat-label">High-Value Cluster</div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#F0E8E0;"><i class="bi bi-people-fill" style="color:#3B1F0E;"></i></div>
      <div class="stat-value"><?= count($classifications) ?></div>
      <div class="stat-label">Customers Analyzed</div>
    </div>
  </div>
</div>

<!-- Top 3 Customers -->
<div class="cafe-card mb-4">
  <h6 class="fw-bold mb-3" style="color:var(--cafe-brown);">
    <i class="bi bi-trophy-fill me-2" style="color:#C8824A;"></i>Top 3 Customers by ML Analysis
  </h6>
  <div class="row g-3">
    <?php foreach ($topCustomers as $i => $c): ?>
    <div class="col-md-4">
      <div class="p-3 rounded-3 text-center" style="background:<?= $i===0?'#FFF3CD':($i===1?'#F0F0F0':'#FFF8F0') ?>; border:1px solid #ecddd0;">
        <div style="font-size:2rem;"><?= $i===0?'🥇':($i===1?'🥈':'🥉') ?></div>
        <div class="fw-bold mt-1"><?= htmlspecialchars($c['name']) ?></div>
        <div class="text-muted" style="font-size:.8rem;"><?= $c['total_orders'] ?> orders</div>
        <div class="fw-bold" style="color:var(--cafe-brown);">₱<?= number_format($c['total_spent'],2) ?></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Customer Classification -->
<div class="cafe-card mb-4">
  <h6 class="fw-bold mb-1" style="color:var(--cafe-brown);">
    <i class="bi bi-diagram-3-fill me-2"></i>Customer Classification
  </h6>
  <p class="text-muted mb-3" style="font-size:.82rem;">
    Rule-based ML model classifying customers by order frequency, recency, and spending behavior.
  </p>
  <div class="cafe-table">
    <table class="table table-hover mb-0">
      <thead>
        <tr>
          <th>#</th><th>Customer</th><th>Total Orders</th>
          <th>Total Spent</th><th>Days Since Order</th>
          <th>ML Label</th><th>Confidence</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($classifications as $i => $row): ?>
        <tr>
          <td><?= $i+1 ?></td>
          <td class="fw-medium"><?= htmlspecialchars($row['customer_name']) ?></td>
          <td><?= $row['total_orders'] ?></td>
          <td>₱<?= number_format($row['total_spent'],2) ?></td>
          <td><?= $row['days_since'] ?></td>
          <td>
            <span class="status-badge badge-<?= $row['color'] === 'info' ? 'pending' : ($row['color'] === 'danger' ? 'cancelled' : 'completed') ?> badge bg-<?= $row['color'] ?> bg-opacity-10 text-<?= $row['color'] ?>">
              <i class="<?= $row['icon'] ?> me-1"></i><?= $row['label'] ?>
            </span>
          </td>
          <td>
            <div class="d-flex align-items-center gap-2">
              <div class="progress flex-grow-1" style="height:6px; width:80px;">
                <div class="progress-bar bg-<?= $row['color'] ?>" style="width:<?= $row['confidence'] ?>%"></div>
              </div>
              <span style="font-size:.75rem;"><?= $row['confidence'] ?>%</span>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Order Prediction -->
<div class="cafe-card mb-4">
  <h6 class="fw-bold mb-1" style="color:var(--cafe-brown);">
    <i class="bi bi-graph-up-arrow me-2"></i>Order Prediction — Predicted Frequent Buyers
  </h6>
  <p class="text-muted mb-3" style="font-size:.82rem;">
    Weighted scoring model (order volume, recency, completion rate, item variety) predicts reorder likelihood.
  </p>
  <div class="cafe-table">
    <table class="table table-hover mb-0">
      <thead>
        <tr><th>#</th><th>Customer</th><th>Orders</th><th>Last Seen (days ago)</th><th>Reorder Probability</th><th>Verdict</th></tr>
      </thead>
      <tbody>
        <?php foreach ($predictions as $i => $row): ?>
        <tr>
          <td><?= $i+1 ?></td>
          <td class="fw-medium"><?= htmlspecialchars($row['customer_name']) ?></td>
          <td><?= $row['total_orders'] ?></td>
          <td><?= $row['days_since'] ?></td>
          <td>
            <div class="d-flex align-items-center gap-2">
              <div class="progress flex-grow-1" style="height:8px; width:100px;">
                <div class="progress-bar bg-<?= $row['color'] ?>" style="width:<?= $row['probability'] ?>%"></div>
              </div>
              <span class="fw-bold" style="font-size:.85rem;"><?= $row['probability'] ?>%</span>
            </div>
          </td>
          <td><span class="badge bg-<?= $row['color'] ?>"><?= $row['verdict'] ?></span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- K-Means Clustering -->
<div class="cafe-card mb-4">
  <h6 class="fw-bold mb-1" style="color:var(--cafe-brown);">
    <i class="bi bi-pie-chart-fill me-2"></i>Customer Clustering — K-Means (k=3)
  </h6>
  <p class="text-muted mb-3" style="font-size:.82rem;">
    K-Means algorithm groups customers into High / Mid / Low value clusters based on spending and order volume.
  </p>
  <div class="cafe-table">
    <table class="table table-hover mb-0">
      <thead>
        <tr><th>#</th><th>Customer</th><th>Total Orders</th><th>Total Spent</th><th>Cluster Group</th></tr>
      </thead>
      <tbody>
        <?php foreach ($clusters as $i => $row): ?>
        <tr>
          <td><?= $i+1 ?></td>
          <td class="fw-medium"><?= htmlspecialchars($row['customer_name']) ?></td>
          <td><?= $row['total_orders'] ?></td>
          <td>₱<?= number_format($row['total_spent'],2) ?></td>
          <td>
            <span class="badge bg-<?= $row['color'] ?>">
              <i class="<?= $row['icon'] ?> me-1"></i><?= $row['cluster_label'] ?>
            </span>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Product Recommendations -->
<div class="cafe-card mb-4">
  <h6 class="fw-bold mb-1" style="color:var(--cafe-brown);">
    <i class="bi bi-lightbulb-fill me-2"></i>Product Recommendation System
  </h6>
  <p class="text-muted mb-3" style="font-size:.82rem;">
    Collaborative-filtering model suggests unordered items ranked by the customer's preferred category and global popularity.
  </p>
  <div class="row g-3">
    <?php foreach ($recommendations as $rec): ?>
    <div class="col-md-6 col-xl-4">
      <div class="p-3 rounded-3" style="border:1px solid #ecddd0; background:var(--cafe-foam);">
        <div class="fw-bold mb-2" style="color:var(--cafe-brown);">
          <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($rec['customer_name']) ?>
          <?php if ($rec['fav_category'] !== 'N/A'): ?>
            <span class="cat-chip ms-1"><?= htmlspecialchars($rec['fav_category']) ?> lover</span>
          <?php endif; ?>
        </div>
        <?php if (empty($rec['recommendations'])): ?>
          <p class="text-muted mb-0" style="font-size:.82rem;">Has tried all available items! 🎉</p>
        <?php else: ?>
          <?php foreach ($rec['recommendations'] as $j => $item): ?>
          <div class="d-flex justify-content-between align-items-center py-1 <?= $j < count($rec['recommendations'])-1 ? 'border-bottom' : '' ?>">
            <span style="font-size:.85rem;">
              <span class="text-muted me-1"><?= $j+1 ?>.</span>
              <?= htmlspecialchars($item['name']) ?>
              <span class="cat-chip ms-1"><?= $item['category'] ?></span>
            </span>
            <span class="fw-bold" style="font-size:.82rem; color:var(--cafe-caramel);">₱<?= number_format($item['price'],2) ?></span>
          </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Staff Performance -->
<div class="cafe-card mb-4">
  <h6 class="fw-bold mb-1" style="color:var(--cafe-brown);">
    <i class="bi bi-person-badge-fill me-2"></i>Staff Performance Insight
  </h6>
  <p class="text-muted mb-3" style="font-size:.82rem;">
    ML scoring identifies the most active and efficient staff based on orders handled and completion rate.
  </p>
  <div class="cafe-table">
    <table class="table table-hover mb-0">
      <thead>
        <tr><th>#</th><th>Staff Name</th><th>Role</th><th>Orders Handled</th><th>Completed</th><th>Revenue Generated</th><th>Completion Rate</th><th>ML Badge</th></tr>
      </thead>
      <tbody>
        <?php foreach ($staffInsights as $i => $row): ?>
        <tr>
          <td><?= $i+1 ?></td>
          <td class="fw-medium"><?= htmlspecialchars($row['full_name']) ?></td>
          <td><span class="cat-chip"><?= $row['role'] ?></span></td>
          <td><?= $row['total_orders_handled'] ?></td>
          <td><?= $row['completed'] ?></td>
          <td>₱<?= number_format($row['revenue_generated'],2) ?></td>
          <td>
            <div class="d-flex align-items-center gap-2">
              <div class="progress flex-grow-1" style="height:6px; width:60px;">
                <div class="progress-bar bg-success" style="width:<?= $row['completion_rate'] ?>%"></div>
              </div>
              <?= $row['completion_rate'] ?>%
            </div>
          </td>
          <td><span class="badge bg-<?= $row['badge_color'] ?>"><?= $row['badge'] ?></span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'partials/footer.php'; ?>
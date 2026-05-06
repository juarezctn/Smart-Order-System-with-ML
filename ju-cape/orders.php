<?php
// orders.php
require_once 'classes/Auth.php';
require_once 'classes/Order.php';
require_once 'classes/Customer.php';
require_once 'classes/MenuItem.php';

$auth = new Auth();
$auth->requireLogin();
$cu = $auth->currentUser();

$orderModel    = new Order();
$customerModel = new Customer();
$menuModel     = new MenuItem();
$msg = $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action   = $_POST['action']      ?? '';
    $custName = trim($_POST['customer_name']  ?? '');
    $custPhone= trim($_POST['customer_phone'] ?? '');
    $menuId   = (int)($_POST['menu_item_id'] ?? 0);
    $qty      = max(1, (int)($_POST['quantity'] ?? 1));
    $notes    = trim($_POST['notes'] ?? '');
    $status   = $_POST['status'] ?? 'pending';

    if ($action === 'create') {
        $item = $menuModel->findById($menuId);
        if (!$custName || !$menuId || !$item) {
            $err = 'Customer name and menu item are required.';
        } else {
            // Find or create customer
            $customer = $customerModel->findByName($custName);
            if (!$customer) {
                $custId = $customerModel->create($custName, '', $custPhone, $cu['id']);
            } else {
                $custId = $customer['id'];
            }
            $total = $item['price'] * $qty;
            $orderModel->create($custId, $menuId, $qty, $total, $notes, $cu['id']);
            $msg = 'Order placed successfully!';
        }
    } elseif ($action === 'edit') {
        $id   = (int)$_POST['id'];
        $item = $menuModel->findById($menuId);
        if (!$custName || !$item) {
            $err = 'Customer name and menu item are required.';
        } else {
            // Find or create customer
            $customer = $customerModel->findByName($custName);
            if (!$customer) {
                $custId = $customerModel->create($custName, '', $custPhone, $cu['id']);
            } else {
                $custId = $customer['id'];
            }
            $total = $item['price'] * $qty;
            $orderModel->update($id, $custId, $menuId, $qty, $total, $status, $notes);
            $msg = 'Order updated!';
        }
    }
}
if (isset($_GET['delete'])) {
    $orderModel->delete((int)$_GET['delete']); $msg = 'Order deleted.';
}

$orders    = $orderModel->getAllWithDetails();
$menuItems = $menuModel->getAvailable();
$pageTitle = 'Orders';
include 'partials/header.php';
?>

<?php if ($msg): ?><div class="alert alert-success py-2 mb-3"><i class="bi bi-check-circle me-1"></i><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger  py-2 mb-3"><i class="bi bi-x-circle me-1"></i><?= htmlspecialchars($err) ?></div><?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <span style="color:#9a8070;font-size:.85rem;"><?= count($orders) ?> order(s) total</span>
  <button class="btn-cafe btn" data-bs-toggle="modal" data-bs-target="#addModal">
    <i class="bi bi-plus-lg me-1"></i> New Order
  </button>
</div>

<div class="cafe-table">
  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th>Order ID</th>
          <th>Customer Name</th>
          <th>Product</th>
          <th>Category</th>
          <th>Qty</th>
          <th>Total</th>
          <th>Status</th>
          <th>Created By</th>
          <th>Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($orders)): ?>
        <tr><td colspan="10" class="text-center text-muted py-5">No orders yet. Create one!</td></tr>
      <?php endif; ?>
      <?php foreach ($orders as $o): ?>
        <tr>
          <td><span style="color:#9a8070;font-weight:600;">#<?= str_pad($o['id'],4,'0',STR_PAD_LEFT) ?></span></td>
          <td><strong><?= htmlspecialchars($o['customer_name']) ?></strong>
            <div style="font-size:.72rem;color:#9a8070;"><?= htmlspecialchars($o['customer_phone']) ?></div>
          </td>
          <td><?= htmlspecialchars($o['menu_item_name']) ?></td>
          <td><span class="cat-chip"><?= htmlspecialchars($o['category']) ?></span></td>
          <td><?= $o['quantity'] ?></td>
          <td><strong>₱<?= number_format($o['total_price'],2) ?></strong></td>
          <td><span class="status-badge badge-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
          <td style="font-size:.8rem;">
            <i class="bi bi-person-fill me-1" style="color:var(--cafe-caramel);"></i>
            <?= htmlspecialchars($o['created_by_name']) ?>
          </td>
          <td style="font-size:.78rem;color:#9a8070;"><?= date('M d, Y H:i', strtotime($o['created_at'])) ?></td>
          <td>
            <button class="btn btn-sm btn-cafe-outline me-1"
              onclick="editOrder(<?= $o['id'] ?>)">
              <i class="bi bi-pencil"></i>
            </button>
            <a href="?delete=<?= $o['id'] ?>" class="btn btn-sm btn-outline-danger"
               onclick="return confirm('Delete this order?')">
              <i class="bi bi-trash"></i>
            </a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Add Order Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" class="modal-content" id="addOrderForm">
      <input type="hidden" name="action" value="create">
      <div class="modal-header" style="border-bottom:1px solid #ecddd0;">
        <h5 class="modal-title" style="font-family:'Playfair Display',serif;">New Order</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3"><label class="form-label">Customer Name *</label>
          <input name="customer_name" class="form-control" required placeholder="Enter customer name">
        </div>
        <div class="mb-3"><label class="form-label">Customer Phone</label>
          <input name="customer_phone" class="form-control" placeholder="Enter phone number (optional)">
        </div>
        <div class="mb-3"><label class="form-label">Menu Item *</label>
          <select name="menu_item_id" id="addMenuItem" class="form-select" required onchange="calcTotal('add')">
            <option value="">Select item...</option>
            <?php foreach ($menuItems as $m): ?>
              <option value="<?= $m['id'] ?>" data-price="<?= $m['price'] ?>">
                <?= htmlspecialchars($m['name']) ?> — ₱<?= number_format($m['price'],2) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="row g-2 mb-3">
          <div class="col-6">
            <label class="form-label">Quantity</label>
            <input name="quantity" id="addQty" type="number" min="1" value="1" class="form-control" onchange="calcTotal('add')">
          </div>
          <div class="col-6">
            <label class="form-label">Est. Total</label>
            <input id="addTotal" class="form-control" readonly placeholder="₱0.00" style="background:#f9f3ec;">
          </div>
        </div>
        <div class="mb-2"><label class="form-label">Notes</label>
          <textarea name="notes" class="form-control" rows="2" placeholder="Special requests..."></textarea></div>
      </div>
      <div class="modal-footer" style="border-top:1px solid #ecddd0;">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn-cafe btn btn-sm">Place Order</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Order Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <input type="hidden" name="action" value="edit">
      <input type="hidden" name="id" id="eId">
      <div class="modal-header" style="border-bottom:1px solid #ecddd0;">
        <h5 class="modal-title" style="font-family:'Playfair Display',serif;">Edit Order</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3"><label class="form-label">Customer Name *</label>
          <input name="customer_name" id="eCustName" class="form-control" required placeholder="Enter customer name">
        </div>
        <div class="mb-3"><label class="form-label">Customer Phone</label>
          <input name="customer_phone" id="eCustPhone" class="form-control" placeholder="Enter phone number (optional)">
        </div>
        <div class="mb-3"><label class="form-label">Menu Item *</label>
          <select name="menu_item_id" id="eMenu" class="form-select" required onchange="calcTotal('e')">
            <option value="">Select item...</option>
            <?php foreach ($menuItems as $m): ?>
              <option value="<?= $m['id'] ?>" data-price="<?= $m['price'] ?>">
                <?= htmlspecialchars($m['name']) ?> — ₱<?= number_format($m['price'],2) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="row g-2 mb-3">
          <div class="col-6">
            <label class="form-label">Quantity</label>
            <input name="quantity" id="eQty" type="number" min="1" class="form-control" onchange="calcTotal('e')">
          </div>
          <div class="col-6">
            <label class="form-label">Status</label>
            <select name="status" id="eStatus" class="form-select">
              <option value="pending">Pending</option>
              <option value="completed">Completed</option>
              <option value="cancelled">Cancelled</option>
            </select>
          </div>
        </div>
        <div class="mb-2"><label class="form-label">Notes</label>
          <textarea name="notes" id="eNotes" class="form-control" rows="2"></textarea></div>
      </div>
      <div class="modal-footer" style="border-top:1px solid #ecddd0;">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn-cafe btn btn-sm">Update Order</button>
      </div>
    </form>
  </div>
</div>

<?php
// Build orders JSON for edit modal
$ordersJson = json_encode(array_column($orders, null, 'id'), JSON_HEX_TAG);
?>
<script>
const ordersData = <?= $ordersJson ?>;

function calcTotal(prefix) {
  const sel = document.getElementById(prefix === 'add' ? 'addMenuItem' : 'eMenu');
  const qty = parseInt(document.getElementById(prefix === 'add' ? 'addQty' : 'eQty').value) || 1;
  const opt = sel.options[sel.selectedIndex];
  const price = parseFloat(opt?.dataset.price || 0);
  if (prefix === 'add') {
    document.getElementById('addTotal').value = '₱' + (price * qty).toFixed(2);
  }
}

function editOrder(id) {
  const o = ordersData[id];
  if (!o) return;
  document.getElementById('eId').value = id;
  document.getElementById('eCustName').value = o.customer_name || '';
  document.getElementById('eCustPhone').value = o.customer_phone || '';
  document.getElementById('eMenu').value = o.menu_item_id || '';
  document.getElementById('eQty').value = o.quantity;
  document.getElementById('eStatus').value = o.status;
  document.getElementById('eNotes').value = o.notes || '';
  new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>

<?php include 'partials/footer.php'; ?>

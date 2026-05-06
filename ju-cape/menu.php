<?php
// menu.php
require_once 'classes/Auth.php';
require_once 'classes/MenuItem.php';

$auth = new Auth();
$auth->requireLogin();

$model = new MenuItem();
$msg = $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $name   = trim($_POST['name']     ?? '');
    $cat    = trim($_POST['category'] ?? '');
    $price  = (float)($_POST['price'] ?? 0);
    $desc   = trim($_POST['description'] ?? '');
    $avail  = isset($_POST['is_available']) ? 1 : 0;

    if (!$name || !$cat || $price <= 0) {
        $err = 'Name, category, and valid price are required.';
    } else {
        if ($action === 'create') {
            $model->create($name, $cat, $price, $desc);
            $msg = 'Menu item added!';
        } elseif ($action === 'edit') {
            $model->update((int)$_POST['id'], $name, $cat, $price, $desc, $avail);
            $msg = 'Menu item updated!';
        }
    }
}
if (isset($_GET['delete'])) {
    $model->delete((int)$_GET['delete']);
    $msg = 'Item deleted.';
}

$items    = $model->getAll();
$categories = ['Coffee', 'Non-Coffee', 'Pastry', 'Meal'];
$pageTitle  = 'Menu Items';
include 'partials/header.php';
?>

<?php if ($msg): ?><div class="alert alert-success py-2 mb-3"><i class="bi bi-check-circle me-1"></i><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger  py-2 mb-3"><i class="bi bi-x-circle me-1"></i><?= htmlspecialchars($err) ?></div><?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <span style="color:#9a8070;font-size:.85rem;"><?= count($items) ?> menu item(s)</span>
  <button class="btn-cafe btn" data-bs-toggle="modal" data-bs-target="#addModal">
    <i class="bi bi-plus-lg me-1"></i> Add Menu Item
  </button>
</div>

<div class="cafe-table">
  <table class="table">
    <thead>
      <tr><th>#</th><th>Name</th><th>Category</th><th>Price</th><th>Description</th><th>Status</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php if (empty($items)): ?>
      <tr><td colspan="7" class="text-center text-muted py-5">No menu items yet.</td></tr>
    <?php endif; ?>
    <?php foreach ($items as $i => $item): ?>
      <tr>
        <td style="color:#9a8070;"><?= $i+1 ?></td>
        <td><strong><?= htmlspecialchars($item['name']) ?></strong></td>
        <td><span class="cat-chip"><?= htmlspecialchars($item['category']) ?></span></td>
        <td>₱<?= number_format($item['price'], 2) ?></td>
        <td style="font-size:.82rem;color:#6a5040;max-width:200px;"><?= htmlspecialchars($item['description']) ?></td>
        <td>
          <?php if ($item['is_available']): ?>
            <span class="status-badge badge-completed">Available</span>
          <?php else: ?>
            <span class="status-badge badge-cancelled">Unavailable</span>
          <?php endif; ?>
        </td>
        <td>
          <button class="btn btn-sm btn-cafe-outline me-1"
            onclick="editItem(<?= $item['id'] ?>,'<?= addslashes($item['name']) ?>','<?= $item['category'] ?>',<?= $item['price'] ?>,'<?= addslashes($item['description']) ?>',<?= $item['is_available'] ?>)">
            <i class="bi bi-pencil"></i>
          </button>
          <a href="?delete=<?= $item['id'] ?>" class="btn btn-sm btn-outline-danger"
             onclick="return confirm('Delete this menu item?')">
            <i class="bi bi-trash"></i>
          </a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <input type="hidden" name="action" value="create">
      <div class="modal-header" style="border-bottom:1px solid #ecddd0;">
        <h5 class="modal-title" style="font-family:'Playfair Display',serif;">Add Menu Item</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3"><label class="form-label">Item Name *</label>
          <input name="name" class="form-control" placeholder="e.g. Caramel Latte" required></div>
        <div class="row g-2 mb-3">
          <div class="col-6">
            <label class="form-label">Category *</label>
            <select name="category" class="form-select" required>
              <option value="">Choose...</option>
              <?php foreach ($categories as $c): ?><option value="<?= $c ?>"><?= $c ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="col-6">
            <label class="form-label">Price (₱) *</label>
            <input name="price" type="number" step="0.01" min="0" class="form-control" placeholder="0.00" required>
          </div>
        </div>
        <div class="mb-3"><label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="2"></textarea></div>
      </div>
      <div class="modal-footer" style="border-top:1px solid #ecddd0;">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn-cafe btn btn-sm">Add Item</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <input type="hidden" name="action" value="edit">
      <input type="hidden" name="id" id="eId">
      <div class="modal-header" style="border-bottom:1px solid #ecddd0;">
        <h5 class="modal-title" style="font-family:'Playfair Display',serif;">Edit Menu Item</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3"><label class="form-label">Item Name *</label>
          <input id="eName" name="name" class="form-control" required></div>
        <div class="row g-2 mb-3">
          <div class="col-6">
            <label class="form-label">Category *</label>
            <select id="eCat" name="category" class="form-select" required>
              <?php foreach ($categories as $c): ?><option value="<?= $c ?>"><?= $c ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="col-6">
            <label class="form-label">Price (₱) *</label>
            <input id="ePrice" name="price" type="number" step="0.01" class="form-control" required>
          </div>
        </div>
        <div class="mb-3"><label class="form-label">Description</label>
          <textarea id="eDesc" name="description" class="form-control" rows="2"></textarea></div>
        <div class="form-check">
          <input id="eAvail" name="is_available" class="form-check-input" type="checkbox" value="1">
          <label class="form-check-label form-label" for="eAvail">Available for order</label>
        </div>
      </div>
      <div class="modal-footer" style="border-top:1px solid #ecddd0;">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn-cafe btn btn-sm">Update</button>
      </div>
    </form>
  </div>
</div>

<script>
function editItem(id,name,cat,price,desc,avail){
  document.getElementById('eId').value=id;
  document.getElementById('eName').value=name;
  document.getElementById('eCat').value=cat;
  document.getElementById('ePrice').value=price;
  document.getElementById('eDesc').value=desc;
  document.getElementById('eAvail').checked=avail==1;
  new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>

<?php include 'partials/footer.php'; ?>

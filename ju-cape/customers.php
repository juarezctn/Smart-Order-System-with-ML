<?php
// customers.php
require_once 'classes/Auth.php';
require_once 'classes/Customer.php';

$auth = new Auth();
$auth->requireLogin();
$cu = $auth->currentUser();

$model = new Customer();
$msg = $err = '';

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $name   = trim($_POST['name']  ?? '');
    $email  = trim($_POST['email'] ?? '');
    $phone  = trim($_POST['phone'] ?? '');

    if (!$name) { $err = 'Customer name is required.'; }
    else {
        if ($action === 'create') {
            $model->create($name, $email, $phone, $cu['id']);
            $msg = 'Customer added successfully!';
        } elseif ($action === 'edit') {
            $model->update((int)$_POST['id'], $name, $email, $phone);
            $msg = 'Customer updated!';
        }
    }
}
if (isset($_GET['delete'])) {
    $model->delete((int)$_GET['delete']);
    $msg = 'Customer deleted.';
}

$customers = $model->getAll();
$pageTitle = 'Customers';
include 'partials/header.php';
?>

<?php if ($msg): ?><div class="alert alert-success py-2 mb-3"><i class="bi bi-check-circle me-1"></i><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger  py-2 mb-3"><i class="bi bi-x-circle me-1"></i><?= htmlspecialchars($err) ?></div><?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <span style="color:#9a8070;font-size:.85rem;"><?= count($customers) ?> customer(s) registered</span>
  <button class="btn-cafe btn" data-bs-toggle="modal" data-bs-target="#addModal">
    <i class="bi bi-plus-lg me-1"></i> Add Customer
  </button>
</div>

<div class="cafe-table">
  <table class="table">
    <thead>
      <tr>
        <th>#</th><th>Name</th><th>Email</th><th>Phone</th>
        <th>Added By</th><th>Date Added</th><th>Actions</th>
      </tr>
    </thead>
    <tbody>
    <?php if (empty($customers)): ?>
      <tr><td colspan="7" class="text-center text-muted py-5">No customers yet. Add one!</td></tr>
    <?php endif; ?>
    <?php foreach ($customers as $i => $c): ?>
      <tr>
        <td style="color:#9a8070;"><?= $i+1 ?></td>
        <td><strong><?= htmlspecialchars($c['name']) ?></strong></td>
        <td><?= htmlspecialchars($c['email'] ?: '—') ?></td>
        <td><?= htmlspecialchars($c['phone'] ?: '—') ?></td>
        <td><span class="cat-chip"><?= htmlspecialchars($c['created_by_name']) ?></span></td>
        <td style="font-size:.8rem;color:#9a8070;"><?= date('M d, Y', strtotime($c['created_at'])) ?></td>
        <td>
          <button class="btn btn-sm btn-cafe-outline me-1"
            onclick="editCustomer(<?= $c['id'] ?>, '<?= addslashes($c['name']) ?>', '<?= addslashes($c['email']) ?>', '<?= addslashes($c['phone']) ?>')">
            <i class="bi bi-pencil"></i>
          </button>
          <a href="?delete=<?= $c['id'] ?>" class="btn btn-sm btn-outline-danger"
             onclick="return confirm('Delete this customer? All related orders will also be removed.')">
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
        <h5 class="modal-title" style="font-family:'Playfair Display',serif;">Add Customer</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3"><label class="form-label">Full Name *</label>
          <input name="name" class="form-control" placeholder="e.g. Maria Reyes" required></div>
        <div class="mb-3"><label class="form-label">Email</label>
          <input name="email" type="email" class="form-control" placeholder="optional"></div>
        <div class="mb-3"><label class="form-label">Phone</label>
          <input name="phone" class="form-control" placeholder="09xxxxxxxxx"></div>
      </div>
      <div class="modal-footer" style="border-top:1px solid #ecddd0;">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn-cafe btn btn-sm">Save Customer</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <input type="hidden" name="action" value="edit">
      <input type="hidden" name="id" id="editId">
      <div class="modal-header" style="border-bottom:1px solid #ecddd0;">
        <h5 class="modal-title" style="font-family:'Playfair Display',serif;">Edit Customer</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3"><label class="form-label">Full Name *</label>
          <input id="editName" name="name" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Email</label>
          <input id="editEmail" name="email" type="email" class="form-control"></div>
        <div class="mb-3"><label class="form-label">Phone</label>
          <input id="editPhone" name="phone" class="form-control"></div>
      </div>
      <div class="modal-footer" style="border-top:1px solid #ecddd0;">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn-cafe btn btn-sm">Update</button>
      </div>
    </form>
  </div>
</div>

<script>
function editCustomer(id, name, email, phone) {
  document.getElementById('editId').value = id;
  document.getElementById('editName').value = name;
  document.getElementById('editEmail').value = email;
  document.getElementById('editPhone').value = phone;
  new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>

<?php include 'partials/footer.php'; ?>

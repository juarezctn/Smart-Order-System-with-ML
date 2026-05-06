<?php
// users.php
require_once 'classes/Auth.php';
require_once 'classes/User.php';

$auth = new Auth();
$auth->requireLogin();
$cu = $auth->currentUser();

if ($cu['role'] !== 'admin') {
    header('Location: dashboard.php'); exit;
}

$userModel = new User();
$msg = $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action   = $_POST['action']    ?? '';
    $username = trim($_POST['username']  ?? '');
    $fullName = trim($_POST['full_name'] ?? '');
    $password = $_POST['password']  ?? '';
    $role     = $_POST['role']      ?? 'staff';

    if ($action === 'create') {
        if (!$username || !$fullName || !$password) { $err = 'All fields required for new user.'; }
        else {
            $userModel->create($username, $password, $fullName, $role);
            $msg = 'Staff account created!';
        }
    } elseif ($action === 'edit') {
        $userModel->update((int)$_POST['id'], $fullName, $role, $password);
        $msg = 'Account updated!';
    }
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id === (int)$cu['id']) { $err = 'Cannot delete your own account.'; }
    else { $userModel->delete($id); $msg = 'Account deleted.'; }
}

$users     = $userModel->getAll();
$pageTitle = 'Staff Accounts';
include 'partials/header.php';
?>

<?php if ($msg): ?><div class="alert alert-success py-2 mb-3"><i class="bi bi-check-circle me-1"></i><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger  py-2 mb-3"><i class="bi bi-x-circle me-1"></i><?= htmlspecialchars($err) ?></div><?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <span style="color:#9a8070;font-size:.85rem;"><?= count($users) ?> account(s)</span>
  <button class="btn-cafe btn" data-bs-toggle="modal" data-bs-target="#addModal">
    <i class="bi bi-plus-lg me-1"></i> Add Staff
  </button>
</div>

<div class="cafe-table">
  <table class="table">
    <thead>
      <tr><th>#</th><th>Username</th><th>Full Name</th><th>Role</th><th>Joined</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php foreach ($users as $i => $u): ?>
      <tr>
        <td style="color:#9a8070;"><?= $i+1 ?></td>
        <td><code style="background:#f0e8e0;padding:2px 8px;border-radius:4px;"><?= htmlspecialchars($u['username']) ?></code></td>
        <td><?= htmlspecialchars($u['full_name']) ?></td>
        <td>
          <span class="status-badge <?= $u['role']==='admin' ? 'badge-completed' : 'badge-pending' ?>">
            <?= ucfirst($u['role']) ?>
          </span>
        </td>
        <td style="font-size:.8rem;color:#9a8070;"><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
        <td>
          <button class="btn btn-sm btn-cafe-outline me-1"
            onclick="editUser(<?= $u['id'] ?>,'<?= addslashes($u['full_name']) ?>','<?= $u['role'] ?>')">
            <i class="bi bi-pencil"></i>
          </button>
          <?php if ($u['id'] !== (int)$cu['id']): ?>
          <a href="?delete=<?= $u['id'] ?>" class="btn btn-sm btn-outline-danger"
             onclick="return confirm('Delete this account?')">
            <i class="bi bi-trash"></i>
          </a>
          <?php else: ?>
          <span class="text-muted" style="font-size:.75rem;">(you)</span>
          <?php endif; ?>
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
        <h5 class="modal-title" style="font-family:'Playfair Display',serif;">Add Staff Account</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3"><label class="form-label">Username *</label>
          <input name="username" class="form-control" placeholder="barista03" required></div>
        <div class="mb-3"><label class="form-label">Full Name *</label>
          <input name="full_name" class="form-control" placeholder="Juan dela Cruz" required></div>
        <div class="mb-3"><label class="form-label">Password *</label>
          <input name="password" type="password" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Role</label>
          <select name="role" class="form-select">
            <option value="staff">Staff</option>
            <option value="admin">Admin</option>
          </select>
        </div>
      </div>
      <div class="modal-footer" style="border-top:1px solid #ecddd0;">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn-cafe btn btn-sm">Create Account</button>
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
        <h5 class="modal-title" style="font-family:'Playfair Display',serif;">Edit Account</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3"><label class="form-label">Full Name *</label>
          <input id="eName" name="full_name" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">New Password <small style="color:#9a8070;">(leave blank to keep)</small></label>
          <input name="password" type="password" class="form-control" placeholder="••••••••"></div>
        <div class="mb-3"><label class="form-label">Role</label>
          <select id="eRole" name="role" class="form-select">
            <option value="staff">Staff</option>
            <option value="admin">Admin</option>
          </select>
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
function editUser(id,name,role){
  document.getElementById('eId').value=id;
  document.getElementById('eName').value=name;
  document.getElementById('eRole').value=role;
  new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>

<?php include 'partials/footer.php'; ?>

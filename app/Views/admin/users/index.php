<?php $users = $users ?? []; ?>
<?php include __DIR__ . '/../../partials/header.php'; ?>
  <div class="d-flex justify-content-between align-items-center">
    <h4>Users</h4>
    <a class="btn btn-primary" href="?r=admin/users/create">Add User</a>
  </div>
  <div class="mb-3 mt-3">
    <form class="row g-2" method="get" action="">
      <input type="hidden" name="r" value="admin/users">
      <div class="col-md-5"><input name="q" class="form-control" placeholder="Search name or email" value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>"></div>
      <div class="col-md-3">
        <select name="role_id" class="form-select">
          <option value="">All roles</option>
          <?php foreach(($roles ?? []) as $role): ?>
            <option value="<?=htmlspecialchars($role['id'])?>" <?=((string)($role['id']) === (string)($_GET['role_id'] ?? ''))? 'selected' : ''?>><?=htmlspecialchars($role['name'])?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2"><button class="btn btn-primary">Filter</button></div>
      <div class="col-md-2"><a class="btn btn-outline-secondary" href="?r=admin/users">Reset</a></div>
    </form>
  </div>
  <div class="table-responsive">
  <table class="table mt-3">
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach($users as $u): ?>
      <tr>
        <td><?php echo $u['id']; ?></td>
        <td><?php echo htmlspecialchars($u['name']); ?></td>
        <td><?php echo htmlspecialchars($u['email']); ?></td>
        <td><?php echo htmlspecialchars($u['role_name']); ?></td>
        <td>
          <a class="btn btn-sm btn-secondary" href="?r=admin/users/edit&id=<?php echo $u['id']; ?>">Edit</a>
          <a class="btn btn-sm btn-danger" href="?r=admin/users/delete&id=<?php echo $u['id']; ?>" onclick="return confirm('Delete user?')">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <a class="btn btn-secondary" href="?r=admin/dashboard">Back</a>
<?php include __DIR__ . '/../../partials/footer.php'; ?>

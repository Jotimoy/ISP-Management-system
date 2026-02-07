<?php $user = $user ?? []; $roles = $roles ?? []; ?>
<?php include __DIR__ . '/../../partials/header.php'; ?>
  <h4>Edit User</h4>
  <form method="post" action="?r=admin/users/update">
    <input type="hidden" name="id" value="<?php echo $user['id'] ?? ''; ?>">
    <div class="mb-3"><label>Name</label><input name="name" class="form-control" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required></div>
    <div class="mb-3"><label>Email</label><input name="email" class="form-control" type="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required></div>
    <div class="mb-3"><label>New Password (leave blank to keep)</label><input name="password" class="form-control" type="password"></div>
    <div class="mb-3"><label>Role</label><select name="role_id" class="form-control">
      <?php foreach($roles as $r): ?><option value="<?php echo $r['id']; ?>" <?php if(($user['role_id'] ?? '') == $r['id']) echo 'selected'; ?>><?php echo htmlspecialchars($r['name']); ?></option><?php endforeach; ?>
    </select></div>
    <button class="btn btn-primary">Update</button>
    <a class="btn btn-secondary" href="?r=admin/users">Cancel</a>
  </form>
<?php include __DIR__ . '/../../partials/footer.php'; ?>

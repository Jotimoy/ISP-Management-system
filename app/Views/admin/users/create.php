<?php $roles = $roles ?? []; ?>
<?php include __DIR__ . '/../../partials/header.php'; ?>
  <h4>Create User</h4>
  <form method="post" action="?r=admin/users/create_post">
    <div class="mb-3"><label>Name</label><input name="name" class="form-control" required></div>
    <div class="mb-3"><label>Email</label><input name="email" class="form-control" type="email" required></div>
    <div class="mb-3"><label>Password</label><input name="password" class="form-control" type="password" required></div>
    <div class="mb-3"><label>Role</label><select name="role_id" class="form-control">
      <?php foreach($roles as $r): ?><option value="<?php echo $r['id']; ?>"><?php echo htmlspecialchars($r['name']); ?></option><?php endforeach; ?>
    </select></div>
    <button class="btn btn-primary">Create</button>
    <a class="btn btn-secondary" href="?r=admin/users">Cancel</a>
  </form>
<?php include __DIR__ . '/../../partials/footer.php'; ?>

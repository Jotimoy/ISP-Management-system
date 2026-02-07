<?php
$user = $user ?? null;
$bills = $bills ?? [];
?>
<?php include __DIR__ . '/../partials/header.php'; ?>
  <h4>Welcome, <?php echo htmlspecialchars($user['customer_name'] ?? $user['name'] ?? 'Customer'); ?></h4>
  <div class="row mt-3">
    <div class="col-md-4"><div class="card p-3">Total Bills<br><h3><?php echo count($bills); ?></h3></div></div>
    <div class="col-md-4"><a class="btn btn-outline-primary" href="?r=customer/bills">Manage Bills</a></div>
    <div class="col-md-4"><a class="btn btn-outline-secondary" href="?r=customer/profile">Profile</a></div>
  </div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
  <h4>Welcome, <?php echo htmlspecialchars($user['customer_name'] ?? $user['name'] ?? 'Customer'); ?></h4>

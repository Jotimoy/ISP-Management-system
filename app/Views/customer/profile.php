<?php
$user = $user ?? [];
?>
<?php include __DIR__ . '/../partials/header.php'; ?>
  <h4>Your Profile</h4>
  <div class="card p-3">
    <p><strong>Name:</strong> <?php echo htmlspecialchars($user['customer_name'] ?? $user['name'] ?? ''); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['customer_email'] ?? $user['email'] ?? ''); ?></p>
    <p><strong>Address:</strong> <?php echo htmlspecialchars($user['address'] ?? ''); ?></p>
  </div>
  <div class="mt-3"><a href="?r=customer/dashboard" class="btn btn-secondary">Back</a></div>
<?php include __DIR__ . '/../partials/footer.php'; ?>

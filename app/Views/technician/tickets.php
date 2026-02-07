<?php
$tickets = $tickets ?? [];
?>
<?php include __DIR__ . '/../partials/header.php'; ?>
  <h4>Your Assigned Tickets</h4>
  <table class="table table-striped mt-3">
    <thead><tr><th>ID</th><th>Customer</th><th>Priority</th><th>Status</th><th>Created</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach($tickets as $t): ?>
      <tr>
        <td><?php echo $t['id']; ?></td>
        <td><?php echo htmlspecialchars($t['customer_name']); ?></td>
        <td><?php echo htmlspecialchars($t['priority']); ?></td>
        <td><?php echo htmlspecialchars($t['status']); ?></td>
        <td><?php echo htmlspecialchars($t['created_at']); ?></td>
        <td><a class="btn btn-sm btn-primary" href="?r=technician/view&id=<?php echo $t['id']; ?>">Open</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <a class="btn btn-secondary" href="?r=logout">Logout</a>
<?php include __DIR__ . '/../partials/footer.php'; ?>

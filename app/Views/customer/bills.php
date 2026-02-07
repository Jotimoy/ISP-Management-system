<?php
$bills = $bills ?? [];
?>
<?php include __DIR__ . '/../partials/header.php'; ?>
  <h4>Your Bills</h4>
  <table class="table table-striped">
    <thead><tr><th>Invoice</th><th>Month</th><th>Year</th><th>Amount</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach($bills as $b): ?>
      <tr>
        <td>#<?php echo $b['id']; ?></td>
        <td><?php echo $b['month']; ?></td>
        <td><?php echo $b['year']; ?></td>
        <td><?php echo number_format($b['amount'],2); ?></td>
        <td><?php echo htmlspecialchars($b['status']); ?></td>
        <td><a class="btn btn-sm btn-primary" href="?r=customer/invoice&id=<?php echo $b['id']; ?>">Download PDF</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <a class="btn btn-secondary" href="?r=customer/dashboard">Back</a>
<?php include __DIR__ . '/../partials/footer.php'; ?>

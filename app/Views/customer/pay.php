<?php
$bill = $bill ?? [];
?>
<?php include __DIR__ . '/../partials/header.php'; ?>
  <h4>Pay Invoice #<?php echo $bill['id']; ?></h4>
  <div class="card p-3">
    <p><strong>Amount:</strong> <?php echo number_format($bill['amount'],2); ?></p>
    <form method="post" action="?r=customer/pay_process">
      <input type="hidden" name="bill_id" value="<?php echo $bill['id']; ?>">
      <div class="mb-3">
        <label>Payment Method</label>
        <select name="method" class="form-control"><option value="manual">Manual / Cash</option><option value="card">Card (demo)</option></select>
      </div>
      <button class="btn btn-success">Submit Payment</button>
      <a class="btn btn-secondary" href="?r=customer/bills">Cancel</a>
    </form>
  </div>
<?php include __DIR__ . '/../partials/footer.php'; ?>

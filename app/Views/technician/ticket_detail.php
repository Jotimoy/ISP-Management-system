<?php $ticket = $ticket ?? []; ?>
<?php include __DIR__ . '/../partials/header.php'; ?>
  <h4>Ticket #<?php echo $ticket['id'] ?? ''; ?></h4>
  <div class="card p-3">
    <p><strong>Customer:</strong> <?php echo htmlspecialchars($ticket['customer_name'] ?? ''); ?></p>
    <p><strong>Address:</strong> <?php echo htmlspecialchars($ticket['address'] ?? ''); ?></p>
    <p><strong>Priority:</strong> <?php echo htmlspecialchars($ticket['priority'] ?? ''); ?></p>
    <p><strong>Status:</strong> <?php echo htmlspecialchars($ticket['status'] ?? ''); ?></p>
    <p><strong>Description:</strong><br><?php echo nl2br(htmlspecialchars($ticket['description'] ?? '')); ?></p>
  </div>

  <div class="card p-3 mt-3">
    <h5>Update Status / Notes</h5>
    <form method="post" action="?r=technician/update">
      <input type="hidden" name="id" value="<?php echo $ticket['id']; ?>">
      <div class="mb-3"><label>Status</label>
        <select name="status" class="form-control">
          <option value="pending" <?php if(($ticket['status']??'')==='pending') echo 'selected'; ?>>Pending</option>
          <option value="working" <?php if(($ticket['status']??'')==='working') echo 'selected'; ?>>Working</option>
          <option value="fixed" <?php if(($ticket['status']??'')==='fixed') echo 'selected'; ?>>Fixed</option>
        </select>
      </div>
      <div class="mb-3"><label>Notes</label><textarea name="notes" class="form-control" rows="4"></textarea></div>
      <button class="btn btn-primary">Save</button>
      <a class="btn btn-secondary" href="?r=technician/dashboard">Back</a>
    </form>
  </div>
<?php include __DIR__ . '/../partials/footer.php'; ?>

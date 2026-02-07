<?php include __DIR__ . '/../../partials/header.php'; ?>
  <h4>Create Package</h4>
  <form method="post" action="?r=admin/packages/create_post">
    <div class="mb-3"><label>Name</label><input name="name" class="form-control" required></div>
    <div class="mb-3"><label>Speed (Mbps)</label><input type="number" name="speed_mbps" class="form-control" required></div>
    <div class="mb-3"><label>Price</label><input type="text" name="price" class="form-control" required></div>
    <div class="mb-3"><label>Image URL (optional)</label><input name="image_url" class="form-control" placeholder="https://.../image.jpg"></div>
    <div class="mb-3"><label>Billing Cycle</label><select name="billing_cycle" class="form-control"><option value="monthly">Monthly</option><option value="quarterly">Quarterly</option></select></div>
    <button class="btn btn-primary">Create</button>
    <a class="btn btn-secondary" href="?r=admin/packages">Cancel</a>
  </form>
<?php include __DIR__ . '/../../partials/footer.php'; ?>

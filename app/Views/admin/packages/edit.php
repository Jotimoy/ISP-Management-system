<?php $package = $package ?? []; ?>
<?php include __DIR__ . '/../../partials/header.php'; ?>
  <h4>Edit Package</h4>
  <form method="post" action="?r=admin/packages/update">
    <input type="hidden" name="id" value="<?php echo $package['id'] ?? ''; ?>">
    <div class="mb-3"><label>Name</label><input name="name" class="form-control" value="<?php echo htmlspecialchars($package['name'] ?? ''); ?>" required></div>
    <div class="mb-3"><label>Speed (Mbps)</label><input type="number" name="speed_mbps" class="form-control" value="<?php echo (int)($package['speed_mbps'] ?? 0); ?>" required></div>
    <div class="mb-3"><label>Price</label><input type="text" name="price" class="form-control" value="<?php echo htmlspecialchars($package['price'] ?? '0.00'); ?>" required></div>
    <div class="mb-3"><label>Image URL (optional)</label><input name="image_url" class="form-control" value="<?php echo htmlspecialchars($package['image_url'] ?? ''); ?>" placeholder="https://.../image.jpg"></div>
    <div class="mb-3"><label>Billing Cycle</label><select name="billing_cycle" class="form-control"><option value="monthly" <?php if(($package['billing_cycle'] ?? '')==='monthly') echo 'selected'; ?>>Monthly</option><option value="quarterly" <?php if(($package['billing_cycle'] ?? '')==='quarterly') echo 'selected'; ?>>Quarterly</option></select></div>
    <button class="btn btn-primary">Update</button>
    <a class="btn btn-secondary" href="?r=admin/packages">Cancel</a>
  </form>
<?php include __DIR__ . '/../../partials/footer.php'; ?>

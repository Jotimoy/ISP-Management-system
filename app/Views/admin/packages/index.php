<?php
$packages = $packages ?? [];
?>
<?php include __DIR__ . '/../../partials/header.php'; ?>
  <div class="d-flex justify-content-between align-items-center">
    <h4>Packages</h4>
    <a class="btn btn-primary" href="?r=admin/packages/create">Add Package</a>
  </div>
  <div class="mb-3">
    <form class="row g-2" method="get" action="">
      <input type="hidden" name="r" value="admin/packages">
      <div class="col-md-4"><input name="q" class="form-control" placeholder="Search packages by name" value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>"></div>
      <div class="col-md-2"><input name="min_price" class="form-control" placeholder="Min price" value="<?php echo htmlspecialchars($_GET['min_price'] ?? ''); ?>"></div>
      <div class="col-md-2"><input name="max_price" class="form-control" placeholder="Max price" value="<?php echo htmlspecialchars($_GET['max_price'] ?? ''); ?>"></div>
      <div class="col-md-2"><button class="btn btn-primary">Filter</button></div>
      <div class="col-md-2"><a class="btn btn-outline-secondary" href="?r=admin/packages">Reset</a></div>
    </form>
  </div>

  <div class="table-responsive">
  <table class="table mt-3">
    <thead><tr><th></th><th>ID</th><th>Name</th><th>Speed (Mbps)</th><th>Price</th><th>Cycle</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach($packages as $p): ?>
      <tr>
        <td style="width:72px;">
          <?php $img = $p['image_url'] ?? ''; ?>
          <img src="<?php echo $img ? htmlspecialchars($img) : '/ISPManagement/public/img/placeholder.png'; ?>" style="width:56px;height:56px;object-fit:cover;border-radius:6px;">
        </td>
        <td><?php echo $p['id']; ?></td>
        <td><?php echo htmlspecialchars($p['name']); ?></td>
        <td><?php echo (int)$p['speed_mbps']; ?></td>
        <td><?php echo number_format($p['price'],2); ?></td>
        <td><?php echo htmlspecialchars($p['billing_cycle']); ?></td>
        <td>
          <a class="btn btn-sm btn-secondary" href="?r=admin/packages/edit&id=<?php echo $p['id']; ?>">Edit</a>
          <a class="btn btn-sm btn-danger" href="?r=admin/packages/delete&id=<?php echo $p['id']; ?>" onclick="return confirm('Delete package?')">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <a class="btn btn-secondary" href="?r=admin/dashboard">Back</a>
<?php include __DIR__ . '/../../partials/footer.php'; ?>

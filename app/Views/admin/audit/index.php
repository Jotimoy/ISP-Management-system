<?php
$logs = $logs ?? [];
$total = $total ?? 0;
$page = $_GET['page'] ?? 1;
?>
<?php include __DIR__ . '/../../partials/header.php'; ?>
<div class="page-title">
  <h3>Audit Logs</h3>
  <div>
    <a class="btn btn-sm btn-outline-secondary" href="?r=admin/audit_export&<?php echo http_build_query($_GET); ?>">Export CSV</a>
  </div>
</div>

<form class="row g-2 mb-3" method="get" action="">
  <input type="hidden" name="r" value="admin/audit">
  <div class="col-md-3"><input name="q" class="form-control" placeholder="Search action/meta" value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>"></div>
  <div class="col-md-2"><input name="action" class="form-control" placeholder="Action" value="<?php echo htmlspecialchars($_GET['action'] ?? ''); ?>"></div>
  <div class="col-md-2"><input name="user" class="form-control" placeholder="User email" value="<?php echo htmlspecialchars($_GET['user'] ?? ''); ?>"></div>
  <div class="col-md-2"><input type="date" name="from" class="form-control" value="<?php echo htmlspecialchars($_GET['from'] ?? ''); ?>"></div>
  <div class="col-md-2"><input type="date" name="to" class="form-control" value="<?php echo htmlspecialchars($_GET['to'] ?? ''); ?>"></div>
  <div class="col-md-1"><button class="btn btn-primary w-100">Filter</button></div>
</form>

<div class="card p-2">
  <div class="table-responsive">
    <table class="table table-sm">
      <thead><tr><th>ID</th><th>When</th><th>User</th><th>Action</th><th>IP</th><th>Meta</th></tr></thead>
      <tbody>
      <?php foreach($logs as $l): ?>
        <tr>
          <td><?php echo $l['id']; ?></td>
          <td><?php echo $l['created_at']; ?></td>
          <td><?php echo $l['user_id'] ?: '-'; ?></td>
          <td><?php echo htmlspecialchars($l['action']); ?></td>
          <td><?php echo htmlspecialchars($l['ip']); ?></td>
          <td><button class="btn btn-sm btn-outline-secondary" data-meta='<?php echo json_encode($l['meta']); ?>' onclick="showMeta(this)">View</button></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php // simple pagination ?>
<?php $pages = max(1, ceil($total / 50)); ?>
<nav class="mt-3">
  <ul class="pagination">
    <?php for($i=1;$i<=$pages;$i++): ?>
      <li class="page-item <?php if($i==$page) echo 'active'; ?>"><a class="page-link" href="?r=admin/audit&page=<?php echo $i; ?>&<?php echo http_build_query(array_diff_key($_GET, array_flip(['page']))); ?>"><?php echo $i; ?></a></li>
    <?php endfor; ?>
  </ul>
</nav>

<!-- Meta modal -->
<div class="modal" tabindex="-1" id="metaModal">
  <div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Meta</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><pre id="metaContent"></pre></div></div></div>
</div>

<script>
function showMeta(btn){
  try { var m = JSON.parse(btn.getAttribute('data-meta')||'""'); } catch(e){ var m = btn.getAttribute('data-meta'); }
  document.getElementById('metaContent').textContent = typeof m === 'string' ? m : JSON.stringify(m,null,2);
  var modal = new bootstrap.Modal(document.getElementById('metaModal'));
  modal.show();
}
</script>

<?php include __DIR__ . '/../../partials/footer.php'; ?>

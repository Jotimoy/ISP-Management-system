<?php include __DIR__ . '/../partials/header.php'; ?>
<div class="container-fluid py-4">
  <h3>Role Permissions</h3>
  <form method="post" action="/ISPManagement/public/?r=admin/permissions_update">
    <div class="mb-3">
      <label class="form-label">Select Role</label>
      <select name="role_id" id="role_select" class="form-select">
        <?php foreach($roles as $r): ?>
          <option value="<?=htmlspecialchars($r['id'])?>"><?=htmlspecialchars($r['name'])?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div id="perms_container">
      <?php foreach($permissions as $p): ?>
        <div class="form-check">
          <input class="form-check-input perm-checkbox" type="checkbox" value="<?=htmlspecialchars($p['id'])?>" id="perm_<?=htmlspecialchars($p['id'])?>" name="permissions[]">
          <label class="form-check-label" for="perm_<?=htmlspecialchars($p['id'])?>"><?=htmlspecialchars($p['name'])?> &mdash; <?=htmlspecialchars($p['description'] ?? '')?></label>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="mt-3">
      <button class="btn btn-primary">Save</button>
      <a class="btn btn-secondary" href="/ISPManagement/public/?r=admin/dashboard">Cancel</a>
    </div>
  </form>
</div>

<script>
  // fetch current role permissions and toggle checkboxes
  async function loadRole(roleId){
    const res = await fetch('/ISPManagement/public/?r=admin/permissions_fetch&role_id='+roleId);
    if (!res.ok) return;
    const data = await res.json();
    document.querySelectorAll('.perm-checkbox').forEach(cb=>{ cb.checked = data.includes(parseInt(cb.value)); });
  }
  document.getElementById('role_select').addEventListener('change', function(){ loadRole(this.value); });
  // initial load
  loadRole(document.getElementById('role_select').value);
</script>

<?php include __DIR__ . '/../partials/footer.php'; ?>

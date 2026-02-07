<?php
?>
    </div>
  </div>
</div>
<footer class="bg-dark text-white mt-5 p-3">
  <div class="container">
    <div class="d-flex justify-content-between">
      <div>&copy; <?php echo date('Y'); ?> Smart ISP</div>
      <div>Built with Bootstrap</div>
    </div>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Sidebar toggle for mobile
document.addEventListener('DOMContentLoaded', function(){
  var btn = document.getElementById('sidebarToggle');
  var overlay = document.getElementById('sidebarOverlay');
  if (overlay) overlay.style.display = 'none';
  if (btn) {
    btn.addEventListener('click', function(){
      var open = document.body.classList.toggle('sidebar-open');
      if (overlay) overlay.style.display = open ? 'block' : 'none';
    });
  }
  if (overlay) {
    overlay.addEventListener('click', function(){
      document.body.classList.remove('sidebar-open');
      this.style.display = 'none';
    });
  }
  // close sidebar when a mobile nav link is clicked
  document.querySelectorAll('.sidebar .list-group-item').forEach(function(el){
    el.addEventListener('click', function(){
      if (document.body.classList.contains('sidebar-open')){
        document.body.classList.remove('sidebar-open');
        if (overlay) overlay.style.display = 'none';
      }
    });
  });
});
</script>
</body></html>

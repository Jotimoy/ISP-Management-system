<?php
$error = $_GET['error'] ?? null;
?>
<?php include __DIR__ . '/../partials/header.php'; ?>
  <div class="row justify-content-center mt-5">
    <div class="col-md-4">
      <div class="card p-4">
        <h4 class="mb-3">Sign In</h4>
        <?php if($error): ?><div class="alert alert-danger">Invalid credentials</div><?php endif; ?>
        <form method="post" action="?r=login">
          <div class="mb-3"><input class="form-control" name="email" placeholder="Email"></div>
          <div class="mb-3"><input class="form-control" type="password" name="password" placeholder="Password"></div>
          <button class="btn btn-primary w-100">Login</button>
        </form>
      </div>
    </div>
  </div>
<?php include __DIR__ . '/../partials/footer.php'; ?>

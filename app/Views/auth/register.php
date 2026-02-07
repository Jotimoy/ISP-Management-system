<?php include __DIR__ . '/../partials/header.php'; ?>
  <div class="row justify-content-center mt-5">
    <div class="col-md-5">
      <div class="card p-4">
        <h4 class="mb-3">Create Account</h4>
        <?php if(isset($_GET['error'])): ?><div class="alert alert-danger">Please fill all fields or email already used.</div><?php endif; ?>
        <form method="post" action="?r=register">
          <div class="mb-3"><input class="form-control" name="name" placeholder="Full name"></div>
          <div class="mb-3"><input class="form-control" name="email" placeholder="Email"></div>
          <div class="mb-3"><input class="form-control" type="password" name="password" placeholder="Password"></div>
          <button class="btn btn-success w-100">Register</button>
        </form>
        <div class="mt-3"><a href="?r=login">Already have an account? Sign in</a></div>
      </div>
    </div>
  </div>
<?php include __DIR__ . '/../partials/footer.php'; ?>

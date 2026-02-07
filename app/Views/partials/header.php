<?php
?>
<!doctype html>
<html><head>
<meta charset="utf-8">
<title>Fiber@Home - ISP Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link href="/ISPManagement/public/css/style.css" rel="stylesheet">
</head><body class="app-bg">
<nav class="navbar navbar-expand-lg navbar-dark" style="background:linear-gradient(90deg,var(--primary),var(--primary-600));">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="?r=admin/dashboard"><i class="bi bi-wifi-2 me-2"></i> Fiber@Home</a>
    <button id="sidebarToggle" class="btn btn-sm btn-outline-light d-md-none me-2" type="button" aria-label="Toggle sidebar"><i class="bi bi-list"></i></button>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <form class="d-flex ms-auto me-3" role="search">
        <input id="globalSearch" name="q_global" class="form-control form-control-md me-2" type="search" placeholder="Search..." aria-label="Search">
      </form>
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="?r=admin/dashboard">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="?r=admin/packages">Packages</a></li>
        <li class="nav-item"><a class="nav-link" href="?r=admin/users">Users</a></li>
        <?php
          $currentUser = null;
          if (isset($db)) {
              try { $currentUser = \App\Services\Auth::currentUser($db); } catch (\Throwable $e) { $currentUser = null; }
          }
        ?>
        <li class="nav-item d-flex align-items-center me-2">
          <i class="bi bi-person-circle me-2" style="font-size:1.2rem;color:#fff"></i>
          <span class="text-white me-3"><?php echo $currentUser ? htmlspecialchars($currentUser['name']) : 'Account'; ?></span>
        </li>
        <li class="nav-item">
          <a class="btn btn-sm btn-light text-dark" href="?r=customer/profile"><i class="bi bi-person"></i> Profile</a>
        </li>
        <li class="nav-item ms-2">
          <a class="btn btn-sm btn-outline-light" href="?r=logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<div class="app-layout d-flex">
  <div id="sidebarOverlay" class="d-md-none" style="display:none; position:fixed; inset:56px 0 0 0; background:rgba(0,0,0,0.4); z-index:1040;"></div>
  <div class="d-none d-md-block">
    <?php include __DIR__ . '/sidebar.php'; ?>
  </div>
  <div class="main-content flex-fill">
    <div class="container mt-4">

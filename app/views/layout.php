<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CTVM</title>
    <!-- Bootstrap 5 CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <!-- Admin stylesheet (centralized) -->
    <link href="<?php echo (rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') ?: ''); ?>/assets/css/admin.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  </head>
  <style>
    /* Admin panel shared stylesheet */
.admin-wrap { display:flex; min-height:70vh; gap:20px; }
.admin-sidebar { width:220px; background:#0b1b2b; color:#fff; padding:18px; border-radius:8px; display:flex; flex-direction:column; }
.brand { display:flex; align-items:center; gap:10px; margin-bottom:18px; }
.brand-icon { width:48px; height:48px; border-radius:8px; background:#fff; }
.brand-text small { display:block; color:#9fb3d6; }
.side-nav { display:flex; flex-direction:column; gap:8px; margin-top:6px; }
.side-nav a { color:#cfe6ff; padding:8px 10px; border-radius:6px; text-decoration:none; }
.side-nav a.active, .side-nav a:hover { background:rgba(255,255,255,0.06); color:#fff; }
.sidebar-foot { margin-top:auto; }

.admin-main { flex:1; }
.admin-topbar { padding:6px 0 18px; border-bottom:1px solid #e9eef6; margin-bottom:12px; }
.profile-avatar { width:40px; height:40px; border-radius:50%; }

.table-admin { width:100%; border-collapse:collapse; background:#fff; border-radius:8px; overflow:hidden; }
.table-admin thead { background:linear-gradient(90deg,#f4f7fb,#eef4fb); }
.table-admin th, .table-admin td { padding:12px 14px; vertical-align:middle; }
.prod-info { display:flex; gap:12px; align-items:center; }
.prod-thumb { width:64px; height:64px; border-radius:6px; object-fit:cover; }
.prod-name { font-weight:600; }
.btn-outline-primary { border:1px solid #0d6efd; color:#0d6efd; background:transparent; }
.btn-outline-danger { border:1px solid #dc3545; color:#dc3545; background:transparent; }
@media (max-width: 768px) {
  .admin-wrap { flex-direction:column; }
  .admin-sidebar { width:100%; flex-direction:row; align-items:center; }
  .side-nav { flex-direction:row; gap:6px; margin-left:10px; }
}

/* Mobile login styles */
.mobile-login { background: linear-gradient(180deg, #f3f7fb 0%, #ffffff 100%); }
.mobile-card { border: 1px solid #eef4fb; }
.mobile-card .form-control { border-radius: 12px; }
.mobile-card .btn { border-radius: 10px; }
.mobile-card img { box-shadow: 0 6px 18px rgba(18,38,63,0.08); }
  </style>

  <body>
    <?php
      // compute request path early so some pages (like the mobile user login) can hide the navbar
      $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '/';
      $requestPath = rtrim($requestPath, '/');
      if ($requestPath === '') { $requestPath = '/'; }
    ?>

  <?php
    // Determine if the current request is for the backend
    $isBackend = str_starts_with($requestPath, '/admin');
  ?>

  <?php if (!in_array($requestPath, ['/user/login', '/user/register'])): ?>
    <nav class="navbar navbar-expand-lg <?php echo $isBackend ? 'navbar-dark bg-dark' : 'navbar-dark bg-primary'; ?> mb-4">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?php echo $url($isBackend ? 'admin/index' : 'products/index'); ?>">
          <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQhAgfsMdQxnXaYYDZ1P2y2cf00mivSd6r2EQ&s" alt="MV Logo" style="height:32px; margin-right:8px;">
          CTVM
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
          <ul class="navbar-nav ms-auto">
            <?php if (!$isBackend): ?>
              <?php
                $cart = $_SESSION['cart'] ?? [];
                $cartCount = 0;
                foreach ($cart as $qty) { $cartCount += (int)$qty; }
              ?>
              <li class="nav-item dropdown me-2">
                <a class="nav-link dropdown-toggle position-relative" href="#" id="cartDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  <i style="color:white" class="bi bi-cart-check"></i>
                  <?php if ($cartCount > 0): ?>
                    <span class="badge bg-danger rounded-pill position-absolute" style="top:0; right:0; transform: translate(40%, -40%);"><?php echo $cartCount; ?></span>
                  <?php endif; ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end p-2" aria-labelledby="cartDropdown" style="min-width:260px;">
                  <?php if (empty($cart)): ?>
                    <li class="small text-muted px-2">Cart is empty</li>
                  <?php else: ?>
                    <?php 
                      $productModel = new \App\Models\Product($this->config);
                      foreach ($cart as $pid => $qty):
                        $prod = $productModel->find($pid);
                        if (!$prod) continue;
                    ?>
                      <li class="d-flex align-items-center justify-content-between px-2 py-1">
                        <div>
                          <div class="small fw-semibold"><?php echo htmlspecialchars($prod['name']); ?></div>
                          <div class="small text-muted">Qty: <?php echo $qty; ?></div>
                        </div>
                        <form method="post" action="<?php echo $url('cart/remove'); ?>">
                          <input type="hidden" name="product_id" value="<?php echo $pid; ?>">
                          <button class="btn btn-sm btn-link text-danger" type="submit">Remove</button>
                        </form>
                      </li>
                      <li><hr class="dropdown-divider"></li>
                    <?php endforeach; ?>
                    <li class="px-2"><a class="btn btn-primary w-100" href="<?php echo $url('orders/create'); ?>">Checkout</a></li>
                  <?php endif; ?>
                </ul>
              </li>
            <?php endif; ?>
            <?php
              $currentRole = $_SESSION['role'] ?? null;
              if ($currentRole == 'admin'):
            ?>
            <li class="nav-item"><a class="nav-link" href="<?php echo $url('/logout'); ?>">Logout (<?php echo htmlspecialchars($currentRole); ?>)</a></li>
            <?php elseif ($currentRole == 'user'): ?>
            <li class="nav-item"><a class="nav-link" href="<?php echo $url('/logout'); ?>">Logout (<?php echo htmlspecialchars($currentRole); ?>)</a></li>
            <?php elseif (!$isBackend): ?>
            <li class="nav-item"><a class="nav-link" href="<?php echo $url('user/login'); ?>">Login</a></li>
            <li class="nav-item"><a class="nav-link" href="<?php echo $url('user/register'); ?>">Register</a></li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </nav>
  <?php endif; ?>

    <main class="container-fluid">
      <div class="container">
    
      <?php
        $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '/';
        if (strpos($requestPath, '/admin') === 0 && ($currentRole === 'admin')): ?>
        <div class="admin-wrap">
          <aside class="admin-sidebar">
            <div class="brand">
              <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQhAgfsMdQxnXaYYDZ1P2y2cf00mivSd6r2EQ&s" alt="MV Logo" style="height:32px; margin-right:8px;">
              <div class="brand-text">
                <strong>Vending</strong>
                <small>Admin</small>
              </div>
            </div>
            <nav class="side-nav">
              <a href="<?php echo $url('admin'); ?>" class="active">Products</a>
              <a href="<?php echo $url('admin/users'); ?>" class="active">Admin Users</a>
              <a href="<?php echo $url('admin/orders'); ?>" class="active">Orders</a>
              <a href="<?php echo $url('admin/customers'); ?>" class="active">Customers</a>
              <a href="<?php echo $url('admin/machines'); ?>" class="active">Machine</a>
              <a href="<?php echo $url('admin/categories'); ?>" class="active">Category</a>
            </nav>
            <div class="sidebar-foot">
              <a href="<?php echo $url('/logout'); ?>" class="btn btn-link">Logout</a>
            </div>
          </aside>
          <?php echo $content; ?>
        </div>
      <?php else: ?>
        <?php echo $content; ?>
      <?php endif; ?>
      </div>
    </main>

  <!-- Bootstrap 5 JS (CDN) -->   
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
  </body>
  </html>

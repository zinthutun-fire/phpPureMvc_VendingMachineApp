<div class="vm-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <?php $mid = $machine['id'] ?? 1; ?>
    <?php $machine_name = $machine['name'] ?? 'Vending Machine'; ?>
    <h1 class="vm-title"> <?php echo htmlspecialchars($machine_name); ?></h1>
    <p class="text-muted vm-sub">Choose a snack or drink — fast checkout.</p>
  </div>
  <?php if ($currentRole === 'admin'): ?>
    <a class="btn btn-success" href="<?php echo $url('admin'); ?>">Admin Panel</a>
  <?php endif; ?>
</div>

<?php // Category horizontal bar ?>
<?php if (!empty($categories ?? [])): ?>
  <div class="category-bar-wrapper mb-3">
    <div class="category-bar">
      <a href="<?php echo $url('products/index'); ?>" class="btn btn-sm <?php echo empty($selectedCategory) ? 'btn-primary' : 'btn-outline-primary'; ?> me-2">All</a>
      <?php foreach ($categories as $cat): ?>
        <?php $cid = $cat['id'] ?? ''; $cname = $cat['name'] ?? $cat['descriptin'] ?? 'Category'; ?>
        <a href="<?php echo $url('products/index'); ?>?category=<?php echo htmlspecialchars($cid); ?>" class="btn btn-sm <?php echo ((int)($selectedCategory ?? 0) === (int)$cid) ? 'btn-primary' : 'btn-outline-primary'; ?> me-2"><?php echo htmlspecialchars($cname); ?></a>
      <?php endforeach; ?>
    </div>
  </div>
<?php endif; ?>

<?php if (!empty($_GET['order_success'])): ?>
  <div class="alert alert-success">Order placed successfully. Thank you!</div>
<?php endif; ?>

<?php if (empty($products)): ?>
  <div class="alert alert-info">No products available right now.</div>
<?php else: ?>
  <div class="vm-grid">
    <!-- <?php foreach ($products as $p): ?>
      <article class="vm-card">
        <div class="vm-media" style="background-image: url('https://via.placeholder.com/600x400?text=<?php echo urlencode($p['name']); ?>')" aria-hidden="true">
          <img src="https://via.placeholder.com/600x400?text=<?php echo urlencode($p['name']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" class="img-fluid d-md-none">
        </div>
        <div class="vm-body">
          <h3 class="vm-name"><?php echo htmlspecialchars($p['name']); ?></h3>
          <p class="vm-price">$<?php echo number_format($p['price'],2); ?></p>
          <p class="vm-desc text-muted">Quick pick — ready to dispense.</p>
          <div class="vm-actions">
            <a class="btn btn-primary vm-btn" href="<?php echo $url('orders/create', ['product_id' => $p['id']]); ?>">Buy</a>
          </div>
        </div>
      </article>
    <?php endforeach; ?> -->
  </div>
    <div class="vm-grid">
      <?php foreach ($products as $p): ?>
        <?php
          $thumb = 'https://via.placeholder.com/600x400?text=' . urlencode($p['name']);
          if (!empty($p['images'])) {
            $imgs = json_decode($p['images'], true);
            if (!empty($imgs) && is_array($imgs)) {
              $thumb = \App\Core\Utility::imageUrl($imgs[0]);
            }
          }
        ?>
        <article class="vm-card">
          <a href="<?php echo $url('products/show', ['id' => $p['id']]); ?>" class="vm-media-link">
            <div class="vm-media" style="background-image: url('<?php echo htmlspecialchars($thumb); ?>')" aria-hidden="true">
              <img src="<?php echo htmlspecialchars($thumb); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" class="img-fluid d-md-none">
            </div>
          </a>
          <div class="vm-body">
            <h3 class="vm-name"><?php echo htmlspecialchars($p['name']); ?></h3>
            <p class="vm-price">$<?php echo number_format($p['price'],2); ?></p>
            <p class="vm-desc text-muted">
              <?php
                $description = $p['description'] ?? 'Quick pick — ready to dispense.';
                $limit = 50; // set your character limit

                if (strlen($description) > $limit) {
                    $shortDescription = substr($description, 0, $limit) . '...';
                } else {
                    $shortDescription = $description;
                }

                echo htmlspecialchars($shortDescription);
                ?>
            </p>
            <div class="vm-actions ">
              <a class="btn btn-primary vm-btn me-2" href="<?php echo $url('orders/create', ['product_id' => $p['id']]); ?>">Buy</a>
              <form class="mt-2" method="post" action="<?php echo $url('cart/add'); ?>" style="display:inline-block; width: 100%;">
                <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                <input type="hidden" name="quantity" value="1">
                <button class="btn btn-outline-secondary vm-btn me-2" type="submit">Add to cart</button>
              </form>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

  <style>
    /* Scoped vending-machine styles */
    .vm-header .vm-title { margin: 0; font-size: 1.75rem; }
    .vm-sub { margin: 0; }
    .vm-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 1rem;
    }
    .vm-card {
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.06);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      transition: transform .12s ease, box-shadow .12s ease;
    }
    .vm-card:hover { transform: translateY(-6px); box-shadow: 0 12px 30px rgba(0,0,0,0.10); }
    .vm-media { height: 140px; background-size: cover; background-position: center; }
    .vm-body { padding: 12px 14px 16px; display:flex; flex-direction:column; gap:6px; }
    .vm-name { font-size: 1.05rem; margin: 0; }
    .vm-price { font-weight: 700; color: #0d6efd; margin: 0; }
    .vm-desc { margin: 0; font-size: 0.85rem; }
    .vm-actions { margin-top: 8px; }
    .vm-btn { width: 100%; padding: 10px 12px; font-weight: 600; }
  /* Category bar styles */
  .category-bar-wrapper { overflow: hidden; }
  .category-bar { display:flex; gap: .5rem; overflow-x: auto; padding: .25rem 0; -webkit-overflow-scrolling: touch; }
  /* hide scrollbar but keep scrollable */
  .category-bar::-webkit-scrollbar { height: 0; }
  .category-bar { -ms-overflow-style: none; scrollbar-width: none; }
  .category-bar a { white-space: nowrap; }
    @media (min-width: 768px) { .vm-media { height: 160px; } }
  </style>
<?php endif; ?>

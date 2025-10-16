<main class="admin-main">
  <header class="admin-topbar d-flex align-items-center justify-content-between">
    <div>
      <h2 class="mb-0">Product Update History</h2>
      <p class="text-muted small mb-0">Shows product name, updated quantity and update time.</p>
    </div>
    <div>
      <a class="btn btn-secondary" href="<?= $url('admin') ?>">Back to Products</a>
    </div>
  </header>

  <section class="admin-content mt-3">
    <form class="mb-3 d-flex" method="get">
      <input type="text" name="q" class="form-control form-control-sm me-2" placeholder="Search product name" value="<?= htmlspecialchars($q ?? '') ?>" />
      <?php if (!empty($product_id)): ?>
        <input type="hidden" name="product_id" value="<?= (int)$product_id ?>" />
      <?php endif; ?>
      <button class="btn btn-sm btn-outline-primary" type="submit">Search</button>
    </form>

    <?php if (empty($rows)): ?>
      <div class="alert alert-info">No history found.</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr><th>#</th><th>Product</th><th>Updated Quantity</th><th>Updated Time</th></tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td><?= htmlspecialchars($r['id']) ?></td>
                <td><?= htmlspecialchars($r['product_name']) ?></td>
                <td><?= htmlspecialchars($r['updated_quantity']) ?></td>
                <td><?= htmlspecialchars($r['updated_qt_time']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?php if (($pages ?? 1) > 1): ?>
      <nav>
        <ul class="pagination">
          <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>"><a class="page-link" href="?q=<?= urlencode($q ?? '') ?>&product_id=<?= (int)($product_id ?? 0) ?>&page=<?= $page-1 ?>">Previous</a></li>
          <?php for ($p=1;$p<=$pages;$p++): ?>
            <li class="page-item <?= $p==$page ? 'active' : '' ?>"><a class="page-link" href="?q=<?= urlencode($q ?? '') ?>&product_id=<?= (int)($product_id ?? 0) ?>&page=<?= $p ?>"><?= $p ?></a></li>
          <?php endfor; ?>
          <li class="page-item <?= ($page >= $pages) ? 'disabled' : '' ?>"><a class="page-link" href="?q=<?= urlencode($q ?? '') ?>&product_id=<?= (int)($product_id ?? 0) ?>&page=<?= $page+1 ?>">Next</a></li>
        </ul>
      </nav>
      <?php endif; ?>
    <?php endif; ?>

  </section>
</main>

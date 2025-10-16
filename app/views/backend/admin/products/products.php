
  <main class="admin-main">
    <header class="admin-topbar d-flex align-items-center justify-content-between">
      <div class="top-left">
        <h2 class="mb-0">Products</h2>
        <p class="text-muted small mb-0">Manage vending machine items</p>
      </div>
      <div class="top-right d-flex align-items-center">
        <a class="btn btn-success me-3" href="<?php echo $url('admin/product/create'); ?>">Create Product</a>
          <form class="d-flex" method="get" style="margin-right:1rem;">
            <input type="text" name="q" class="form-control form-control-sm" placeholder="Search products" value="<?= htmlspecialchars($q ?? '') ?>" />
            <button class="btn btn-sm btn-outline-secondary ms-2" type="submit">Search</button>
          </form>
        <!-- <div class="profile">
          <img class="profile-avatar" src="https://via.placeholder.com/40?text=AD" alt="profile">
        </div> -->
      </div>
    </header>

    <section class="admin-content">
      <?php if (empty($products)): ?>
        <div class="alert alert-info">No products yet.</div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-admin">
            <thead>
              <tr>
                <th>#</th>
                <th>Product</th>
                <th class="text-end">Price</th>
                <th class="text-end">Quantity</th>
                <th class="text-center">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($products as $p): ?>
                <?php
                  $rowClass = '';
                  if ($p['quantity'] < 10 && $p['quantity'] > 5) {
                    $rowClass = 'table-warning';
                  } elseif ($p['quantity'] <= 5) {
                    $rowClass = 'table-danger';
                  }
                ?>
                <tr class="<?php echo $rowClass; ?>">
                  <td><?php echo $p['id']; ?></td>
                  <td>
                    <div class="prod-info">
                      <?php
                        $thumb = 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcShEMAMxnxTtczFKdvDlvlmIk86pkZwvIDpkg&s';
                        if (!empty($p['images'])) {
                          $imgs = json_decode($p['images'], true);
                          if (!empty($imgs) && is_array($imgs)) {
                            $thumb = \App\Core\Utility::imageUrl($imgs[0]);
                          }
                        }
                      ?>
                      <img src="<?php echo htmlspecialchars($thumb); ?>" class="prod-thumb img-fluid">
                      <div>
                        <div class="prod-name"><?php echo htmlspecialchars($p['name']); ?></div>
                        <div class="text-muted small">SKU: VM-<?php echo str_pad($p['id'], 4, '0', STR_PAD_LEFT); ?></div>
                      </div>
                    </div>
                  </td>

                  <td class="text-end">$<?php echo number_format($p['price'],2); ?></td>
                  <td class="text-end"><?php echo number_format($p['quantity'],0); ?></td>
                  <td class="text-center">
                    <a class="btn btn-sm btn-outline-primary me-1" href="<?php echo $url('admin/product/edit', ['id' => $p['id']]); ?>">Edit</a>
                    <a class="btn btn-sm btn-outline-secondary me-1" href="<?php echo $url('admin/products/history', ['product_id' => $p['id']]); ?>">change histories</a>
                    <a class="btn btn-sm btn-outline-danger" href="<?php echo $url('admin/product/delete', ['id' => $p['id']]); ?>" onclick="return confirm('Delete this product?')">Delete</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>
      <?php if (($pages ?? 1) > 1): ?>
      <nav class="mt-3">
        <ul class="pagination">
          <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>"><a class="page-link" href="?q=<?= urlencode($q ?? '') ?>&page=<?= $page-1 ?>">Previous</a></li>
          <?php for ($p=1;$p<=$pages;$p++): ?>
            <li class="page-item <?= $p==$page ? 'active' : '' ?>"><a class="page-link" href="?q=<?= urlencode($q ?? '') ?>&page=<?= $p ?>"><?= $p ?></a></li>
          <?php endfor; ?>
          <li class="page-item <?= ($page >= $pages) ? 'disabled' : '' ?>"><a class="page-link" href="?q=<?= urlencode($q ?? '') ?>&page=<?= $page+1 ?>">Next</a></li>
        </ul>
      </nav>
      <?php endif; ?>
  </main>


<section class="admin-content w-100">
  <div class="card">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h4 class="mb-0">Orders</h4>
        <form class="d-flex" method="get">
          <input type="text" name="q" class="form-control form-control-sm" placeholder="Search product or user" value="<?= htmlspecialchars($q ?? '') ?>" />
          <button class="btn btn-sm btn-outline-secondary ms-2" type="submit">Search</button>
        </form>
      </div>
      <?php if (empty($rows)): ?>
        <div class="alert alert-info">No orders yet.</div>
      <?php else: ?>
        <table class="table table-striped">
          <thead>
            <tr>
              <th>ID</th>
              <th>Product</th>
              <th>Qty</th>
              <th>Total</th>
              <th>User</th>
              <th>Payment</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td><?php echo $r['id']; ?></td>
                <td><?php echo htmlspecialchars($r['product_name'] ?? '-'); ?></td>
                <td><?php echo (int)$r['quantity']; ?></td>
                <td>$<?php echo number_format($r['total_price'], 2); ?></td>
                <td><?php echo htmlspecialchars($r['user_name'] ?? 'Guest'); ?></td>
                <td><?php echo htmlspecialchars($r['payment_method'] ?? ''); ?></td>
                <td><?php echo htmlspecialchars($r['created_at']); ?></td>
                <td>
                  <a class="btn btn-sm btn-primary" href="<?= $url('admin/orders/show', ['id' => $r['id']]) ?>">See</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <?php if (!empty($pages) && $pages > 1): ?>
          <nav aria-label="Orders pagination">
            <ul class="pagination">
              <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                <a class="page-link" href="<?php echo $url('admin/orders') . '?page=' . max(1, $page - 1); ?>">Previous</a>
              </li>
              <?php for ($i = 1; $i <= $pages; $i++): ?>
                <li class="page-item <?php echo ($i === $page) ? 'active' : ''; ?>"><a class="page-link" href="<?php echo $url('admin/orders') . '?page=' . $i; ?>"><?php echo $i; ?></a></li>
              <?php endfor; ?>
              <li class="page-item <?php echo ($page >= $pages) ? 'disabled' : ''; ?>">
                <a class="page-link" href="<?php echo $url('admin/orders') . '?page=' . min($pages, $page + 1); ?>">Next</a>
              </li>
            </ul>
          </nav>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="admin-content w-100">
  <div class="card">
    <div class="card-body">
      <h4>Order #<?= htmlspecialchars($row['id']) ?></h4>
      <dl class="row">
        <dt class="col-sm-3">Product</dt>
        <dd class="col-sm-9"><?= htmlspecialchars($row['product_name'] ?? '-') ?></dd>

        <dt class="col-sm-3">Quantity</dt>
        <dd class="col-sm-9"><?= (int)($row['quantity'] ?? 0) ?></dd>

        <dt class="col-sm-3">Total</dt>
        <dd class="col-sm-9">$<?= number_format($row['total_price'] ?? 0, 2) ?></dd>

        <dt class="col-sm-3">User</dt>
        <dd class="col-sm-9"><?= htmlspecialchars($row['user_name'] ?? 'Guest') ?> (<?= htmlspecialchars($row['user_phone'] ?? '') ?>)</dd>

        <dt class="col-sm-3">Payment</dt>
        <dd class="col-sm-9"><?= htmlspecialchars($row['payment_method'] ?? '') ?></dd>

        <dt class="col-sm-3">Date</dt>
        <dd class="col-sm-9"><?= htmlspecialchars($row['created_at'] ?? '') ?></dd>
      </dl>
      <a class="btn btn-secondary" href="<?= $url('admin/orders') ?>">Back</a>
    </div>
  </div>
</section>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Orders</h2>
  <a class="btn btn-success" href="<?php echo $url('orders/create'); ?>">Create Order</a>
</div>

<?php if (empty($orders)): ?>
  <div class="alert alert-info">No orders yet.</div>
<?php else: ?>
  <div class="list-group">
    <?php foreach ($orders as $o): ?>
      <div class="list-group-item d-flex justify-content-between align-items-center">
        <div>
          <strong><?php echo htmlspecialchars($o['user_name']); ?></strong>
          <div>Product ID: <?php echo htmlspecialchars($o['product_id']); ?></div>
        </div>
        <div>
          <span class="badge bg-secondary"><?php echo htmlspecialchars($o['status']); ?></span>
          <?php if ($o['status'] !== 'accepted'): ?>
            <a class="btn btn-sm btn-primary ms-2" href="<?php echo $url('orders/accept', ['id' => $o['id']]); ?>">Accept</a>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

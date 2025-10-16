<div class="container py-4">
  <h2>Order confirmation</h2>
  <?php if (empty($rows)): ?>
    <div class="alert alert-info">No transaction found.</div>
  <?php else: ?>
    <table class="table">
      <thead><tr><th>Product</th><th>Qty</th><th>Total</th><th>When</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?php echo htmlspecialchars($r['product_name'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($r['quantity']); ?></td>
            <td>$<?php echo number_format($r['total_price'],2); ?></td>
            <td><?php echo htmlspecialchars($r['created_at']); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

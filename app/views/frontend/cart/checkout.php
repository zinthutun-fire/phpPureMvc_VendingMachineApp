<div class="container py-4">
  <h2>Checkout</h2>
  <?php if (empty($items)): ?>
    <div class="alert alert-info">Your cart is empty.</div>
  <?php else: ?>
    <form method="post" action="<?php echo $url('cart/checkout'); ?>">
      <div class="mb-3">
        <label class="form-label">Payment method</label>
        <select name="payment" class="form-select">
          <option value="cash">Cash</option>
          <option value="card">Card</option>
        </select>
      </div>

      <table class="table">
        <thead>
          <tr><th>Product</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th></tr>
        </thead>
        <tbody>
          <?php foreach ($items as $it): ?>
            <tr data-product-id="<?php echo $it['product']['id']; ?>">
              <td><?php echo htmlspecialchars($it['product']['name']); ?></td>
              <td class="text-center">
                <input type="number" name="qty[<?php echo $it['product']['id']; ?>]" value="<?php echo $it['qty']; ?>" min="1" class="form-control qty-input" style="width:80px; margin:0 auto;">
              </td>
              <td class="text-end subtotal">$<?php echo number_format($it['subtotal'], 2); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <div class="d-flex justify-content-between align-items-center">
        <div class="h5">Total: $<?php echo number_format($total, 2); ?></div>
        <div>
          <button class="btn btn-success" type="submit">Buy</button>
        </div>
      </div>
    </form>
  <?php endif; ?>
</div>

<script>
document.querySelectorAll('.qty-input').forEach(function(input) {
  input.addEventListener('change', function() {
    var tr = input.closest('tr');
    var pid = tr.getAttribute('data-product-id');
    var qty = parseInt(input.value) || 1;
    // post to update
    var fd = new FormData();
    fd.append('product_id', pid);
    fd.append('quantity', qty);
    fetch('<?php echo $url('cart/update-qty'); ?>', { method: 'POST', body: fd })
      .then(r => r.json())
      .then(data => {
        if (data.subtotal !== undefined) {
          tr.querySelector('.subtotal').textContent = '$' + Number(data.subtotal).toFixed(2);
        }
        if (data.total !== undefined) {
          document.querySelector('.h5').textContent = 'Total: $' + Number(data.total).toFixed(2);
        }
      }).catch(err => console.error(err));
  });
});
</script>

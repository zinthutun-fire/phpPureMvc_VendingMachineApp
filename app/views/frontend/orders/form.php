<div class="container py-4">
  <h2>Create Order</h2>
  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>
  <?php if (empty($items)): ?>
    <div class="alert alert-info">No products selected.</div>
  <?php else: ?>
    <form method="post" action="<?php echo $url('orders/create'); ?>">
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
            <?php $available = (int)($it['product']['quantity'] ?? 0); ?>
            <tr data-product-id="<?php echo $it['product']['id']; ?>">
              <td><?php echo htmlspecialchars($it['product']['name']); ?></td>
              <td class="text-center">
                <input type="number" name="qty[<?php echo $it['product']['id']; ?>]" value="<?php echo $it['qty']; ?>" min="1" <?php echo $available > 0 ? 'max="' . $available . '"' : ''; ?> data-available="<?php echo $available; ?>" class="form-control qty-input" style="width:80px; margin:0 auto;">
              </td>
              <td class="text-end subtotal">$<?php echo number_format($it['subtotal'], 2); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <div class="d-flex justify-content-between align-items-center">
        <div class="h5">Total: $<?php echo number_format($total, 2); ?></div>
        <div class="" style="width: 10%;">
          <button class="btn btn-lg btn-success vm-btn me-2 w-100" type="submit">Buy</button>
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
    var available = parseInt(input.getAttribute('data-available') || 0);
    if (available > 0 && qty > available) {
      qty = available;
      input.value = qty;
      alert('Quantity reduced to available stock: ' + available);
    }
    if (qty < 1) { qty = 1; input.value = 1; }
    // post to update (same endpoint used by cart)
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

// validate on submit
document.querySelector('form')?.addEventListener('submit', function(e){
  var invalid = [];
  document.querySelectorAll('.qty-input').forEach(function(input){
    var val = parseInt(input.value) || 0;
    var available = parseInt(input.getAttribute('data-available') || 0);
    if (val < 1) { invalid.push('Quantity must be at least 1'); return; }
    if (available > 0 && val > available) { invalid.push('Requested quantity for ' + (input.closest('tr').querySelector('td').textContent || 'product') + ' exceeds available stock (' + available + ')'); }
  });
  if (invalid.length) {
    e.preventDefault();
    alert(invalid.join('\n'));
    return false;
  }
});
</script>

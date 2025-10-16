<div class="product-detail container py-4">
  <div class="row">
    <div class="col-md-6">
      <div class="product-images mb-3">
        <?php $imgs = json_decode($product['images'] ?? '[]', true) ?: []; ?>
        <?php if (!empty($imgs)): ?>
          <div class="main-image mb-2">
            <img src="<?php echo htmlspecialchars(\App\Core\Utility::imageUrl($imgs[0])); ?>" class="img-fluid" alt="<?php echo htmlspecialchars($product['name']); ?>">
          </div>
          <div class="thumbs d-flex gap-2 flex-wrap">
            <?php foreach ($imgs as $i): ?>
              <img src="<?php echo htmlspecialchars(\App\Core\Utility::imageUrl($i)); ?>" class="img-thumbnail" style="max-width:80px; cursor:pointer;" onclick="document.querySelector('.main-image img').src=this.src" />
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="main-image mb-2">
            <img src="https://via.placeholder.com/600x400?text=<?php echo urlencode($product['name']); ?>" class="img-fluid" alt="<?php echo htmlspecialchars($product['name']); ?>">
          </div>
        <?php endif; ?>
      </div>
    </div>
    <div class="col-md-6">
      <h2><?php echo htmlspecialchars($product['name']); ?></h2>
      <p class="text-muted">SKU: VM-<?php echo str_pad($product['id'], 4, '0', STR_PAD_LEFT); ?></p>
      <p class="h4 text-primary">$<?php echo number_format($product['price'], 2); ?></p>
      <p><?php echo nl2br(htmlspecialchars($product['description'] ?? '')); ?></p>

      <div class="d-flex gap-2 mt-3">
        <a class="btn btn-success btn-lg" href="<?php echo $url('orders/create', ['product_id' => $product['id']]); ?>">Buy now</a>
        <form method="post" action="<?php echo $url('cart/add'); ?>">
          <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
          <input type="number" name="quantity" value="1" min="1" class="form-control" style="width:110px; display:inline-block;">
          <button class="btn btn-outline-secondary" type="submit">Add to cart</button>
        </form>
      </div>
    </div>
  </div>
</div>

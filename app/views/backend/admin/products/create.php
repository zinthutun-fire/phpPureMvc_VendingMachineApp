<section class="admin-content">
      <div class="card" style="width: 40rem;">
        <div class="card-body">
            <?php if (!empty($errors ?? [])): ?>
              <div class="alert alert-danger">
                <?php foreach ($errors as $err): ?>
                  <div><?php echo htmlspecialchars($err); ?></div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
            <?php if (!empty($uploadErrors)): ?>
              <div class="alert alert-danger">
                <?php foreach ($uploadErrors as $err): ?>
                  <div><?php echo htmlspecialchars($err); ?></div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          <form method="post" id="product-form" enctype="multipart/form-data" action="<?php echo $url(empty($product) ? 'admin/product/create' : 'admin/product/edit', empty($product) ? [] : ['id' => $product['id']]); ?>">
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input name="name" class="form-control" value="<?php echo htmlspecialchars($product['name'] ?? ''); ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Description</label>
              <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label">Price</label>
              <input name="price" class="form-control" value="<?php echo htmlspecialchars($product['price'] ?? ''); ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Quantity</label>
              <input name="quantity" type="number" min="0" class="form-control" value="<?php echo htmlspecialchars($product['quantity'] ?? 0); ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Category</label>
              <select name="categorys_id" class="form-control">
                <option value="">-- Select category --</option>
                <?php if (!empty($categories ?? [])): ?>
                  <?php foreach ($categories as $cat): ?>
                    <?php $catId = $cat['id'] ?? $cat['categorys_id'] ?? ''; ?>
                    <?php $catName = $cat['name'] ?? $cat['descriptin'] ?? $cat['title'] ?? ''; ?>
                    <option value="<?php echo htmlspecialchars($catId); ?>" <?php echo ((string)($product['categorys_id'] ?? '') === (string)$catId) ? 'selected' : ''; ?>><?php echo htmlspecialchars($catName); ?></option>
                  <?php endforeach; ?>
                <?php else: ?>
                  <option disabled>No categories available</option>
                <?php endif; ?>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Images</label>
              <?php if (!empty($product['images'])): ?>
                <div class="mb-2">
                  <?php foreach (json_decode($product['images'], true) as $image): ?>
                    <img src="<?php echo htmlspecialchars(\App\Core\Utility::imageUrl($image)); ?>" alt="current" class="img-fluid" style="max-width:120px; border-radius:6px; margin-right:5px;">
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
              <input type="file" name="images[]" accept="image/*" class="form-control" id="imageInput" multiple>
              <div id="preview" style="margin-top:.5rem; display:flex; gap:5px; flex-wrap:wrap;"></div>
            </div>
            <button class="btn btn-primary" type="submit"> 
              <?php echo empty($product) ? 'Save' : 'Update'; ?>
              </button>
            <a class="btn btn-secondary" href="<?php echo $url('admin'); ?>">Cancel</a>
          </form>
        </div>
      </div>
    </section>
</div>

<script>
document.getElementById('imageInput')?.addEventListener('change', function (e) {
  const files = e.target.files;
  const out = document.getElementById('preview');
  out.innerHTML = '';
  if (!files.length) return;
  Array.from(files).forEach(file => {
    const img = document.createElement('img');
    img.style.maxWidth = '120px';
    img.style.borderRadius = '6px';
    img.style.marginRight = '5px';
    img.src = URL.createObjectURL(file);
    out.appendChild(img);
  });
});
</script>

<script>
document.getElementById('product-form')?.addEventListener('submit', function(e){
  const name = this.querySelector('[name="name"]').value.trim();
  const price = this.querySelector('[name="price"]').value.trim();
  const qty = this.querySelector('[name="quantity"]').value;
  const errors = [];
  if (!name) errors.push('Name is required');
  if (price === '' || isNaN(price) || Number(price) < 0) errors.push('Price must be a non-negative number');
  if (qty !== '' && (!Number.isInteger(Number(qty)) || Number(qty) < 0)) errors.push('Quantity must be an integer 0 or greater');
  if (errors.length) { e.preventDefault(); alert(errors.join('\n')); }
});
</script>


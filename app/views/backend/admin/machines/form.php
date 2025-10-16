<section class="admin-content w-50">
  <div class="card" style="max-width:640px;">
    <div class="card-body">
      <h4><?php echo empty($machine) ? 'Create Machine' : 'Edit Machine'; ?></h4>
      <?php if (!empty($errors ?? [])): ?>
        <div class="alert alert-danger">
          <ul class="mb-0">
            <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
      <form method="post" action="<?php echo empty($machine) ? $url('admin/machines/create') : $url('admin/machines/edit', ['id' => $machine['id']]); ?>">
        <div class="mb-3">
          <label class="form-label">Name</label>
          <input name="name" class="form-control" value="<?php echo htmlspecialchars($machine['name'] ?? ''); ?>" required maxlength="255">
        </div>
        <div class="mb-3">
          <label class="form-label">Location</label>
          <input name="location" class="form-control" value="<?php echo htmlspecialchars($machine['location'] ?? ''); ?>" maxlength="512">
        </div>
        <button class="btn btn-primary" type="submit"><?= $machine ? 'Update' : 'Save' ?></button>
        <a class="btn btn-secondary" href="<?php echo $url('admin/machines'); ?>">Cancel</a>
      </form>
    </div>
  </div>
</section>

<script>
document.querySelector('form[action*="admin/machines/create"], form[action*="admin/machines/edit"]')?.addEventListener('submit', function(e){
  var name = this.querySelector('[name="name"]').value.trim();
  var loc = this.querySelector('[name="location"]').value.trim();
  var errors = [];
  if (!name) errors.push('Name is required');
  if (name.length > 255) errors.push('Name must be 255 characters or less');
  if (loc.length > 512) errors.push('Location must be 512 characters or less');
  if (errors.length) { e.preventDefault(); alert(errors.join('\n')); }
});
</script>

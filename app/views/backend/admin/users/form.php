<section class="admin-content w-100">
  <div class="card">
    <div class="card-body">
      <h4><?= $user ? 'Edit Backend User' : 'Create Backend User' ?></h4>

      <?php if (!empty($errors ?? [])): ?>
        <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul></div>
      <?php endif; ?>

      <form method="post" id="admin-user-form" action="<?= $url($_SERVER['REQUEST_URI']) ?>">
        <div class="mb-3">
          <label class="form-label">Name</label>
          <input name="name" class="form-control" required maxlength="255" value="<?= htmlspecialchars($user['name'] ?? '') ?>" />
        </div>
        <div class="mb-3">
          <label class="form-label">Phone</label>
          <input name="phone" class="form-control" required value="<?= htmlspecialchars($user['phone'] ?? '') ?>" />
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input name="email" type="email" class="form-control" maxlength="255" value="<?= htmlspecialchars($user['email'] ?? '') ?>" />
        </div>
        <div class="mb-3">
          <label class="form-label">Address</label>
          <input name="address" class="form-control" value="<?= htmlspecialchars($user['address'] ?? '') ?>" />
        </div>
        <div class="mb-3">
          <label class="form-label">Password <?php if ($user): ?><small class="text-muted">(leave blank to keep current)</small><?php endif; ?></label>
          <input name="password" type="password" class="form-control" <?= $user ? '' : 'required' ?> />
        </div>
        <div>
          <button class="btn btn-primary" type="submit"><?= $user ? 'Update' : 'Save' ?></button>
          <a class="btn btn-secondary" href="<?= $url('admin/users') ?>">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</section>

<script>
document.getElementById('admin-user-form').addEventListener('submit', function(e){
  var name = this.querySelector('[name="name"]').value.trim();
  var phone = this.querySelector('[name="phone"]').value.trim();
  var email = this.querySelector('[name="email"]').value.trim();
  var errors = [];
  if (!name) errors.push('Name is required');
  if (!phone) errors.push('Phone is required');
  if (email && !/^\S+@\S+\.\S+$/.test(email)) errors.push('Email appears invalid');
  if (errors.length) { e.preventDefault(); alert(errors.join('\n')); }
});
</script>

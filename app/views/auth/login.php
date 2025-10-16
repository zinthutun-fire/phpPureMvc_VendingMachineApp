<div class="card">
  <div class="card-body">
    <h3>Admin Login</h3>
    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
  <form method="post" action="<?php echo $url('/admin/login'); ?>">
      <div class="mb-3">
        <label class="form-label">UserName</label>
        <input name="username" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input name="password" type="password" class="form-control" required>
      </div>
      <button class="btn btn-primary" type="submit">Login</button>
    </form>
  </div>
</div>

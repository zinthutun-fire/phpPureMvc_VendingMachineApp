<div class="mobile-login d-flex align-items-center justify-content-center vh-100">
  <div class="card shadow-sm mobile-card p-4" style="max-width:480px; width:100%; border-radius:14px;">
    <div class="text-center mb-3">
      <img src="<?php echo htmlspecialchars(\App\Core\Utility::imageUrl('mvlogo.jpg')); ?>" alt="logo" style="width:72px; height:72px; border-radius:12px; object-fit:cover;">
    </div>
    <h4 class="text-center mb-2">Create account</h4>
    <p class="text-center text-muted small mb-3">Register to start using the vending app</p>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger small"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" action="<?php echo $url('user/register'); ?>">
      <div class="mb-2">
        <label class="form-label small">Name</label>
        <input name="name" class="form-control form-control-lg" placeholder="your name" required>
      </div>
      <div class="mb-2">
        <label class="form-label small">Phone Number</label>
        <input name="phone_number" class="form-control form-control-lg" placeholder="your phone number" required>
      </div>
      <div class="mb-2">
        <label class="form-label small">Password</label>
        <input name="password" type="password" class="form-control form-control-lg" placeholder="Create password" required>
      </div>

      <div class="mb-3">
        <label class="form-label small">Confirm password</label>
        <input name="password2" type="password" class="form-control form-control-lg" placeholder="Repeat password" required>
      </div>
      <div class="d-grid mb-2">
        <button class="btn btn-primary btn-lg" type="submit">Create account</button>
      </div>
      <div class="text-center small text-muted">Already have an account? <a href="<?php echo $url('user/login'); ?>">Sign in</a></div>
    </form>
  </div>
</div>

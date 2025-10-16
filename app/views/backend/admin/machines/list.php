<section class="admin-content w-100">
  <div class="card">
    <div class="card-body">
      <h4>Machines <a class="btn btn-sm btn-success float-end" href="<?php echo $url('admin/machines/create'); ?>">Create</a></h4>
      <?php if (empty($machines)): ?>
        <div class="alert alert-info">No machines found.</div>
      <?php else: ?>
        <table class="table table-striped">
          <thead>
            <tr><th>ID</th><th>Name</th><th>Location</th><th>Actions</th></tr>
          </thead>
          <tbody>
            <?php foreach ($machines as $m): ?>
              <tr>
                <td><?php echo $m['id']; ?></td>
                <td><?php echo htmlspecialchars($m['name']); ?></td>
                <td><?php echo htmlspecialchars($m['location'] ?? ''); ?></td>
                <td>
                  <a class="btn btn-sm btn-primary" href="<?php echo $url('admin/machines/edit', ['id' => $m['id']]); ?>">Edit</a>
                  <a class="btn btn-sm btn-danger" href="<?php echo $url('admin/machines/delete', ['id' => $m['id']]); ?>" onclick="return confirm('Delete?');">Delete</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
</section>

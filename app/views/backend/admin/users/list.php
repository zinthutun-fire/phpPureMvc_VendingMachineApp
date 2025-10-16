<section class="admin-content w-100">
  <div class="card">
    <div class="card-body">
      <h4>Backend Users <a class="btn btn-sm btn-success float-end" href="<?= $url('admin/users/create') ?>">Create</a></h4>
      <form class="mb-3" method="get">
        <div class="input-group">
          <input type="text" name="q" class="form-control" placeholder="Search name/email/phone" value="<?= htmlspecialchars($q ?? '') ?>" />
          <button class="btn btn-outline-secondary" type="submit">Search</button>
        </div>
      </form>
      <?php if (empty($rows)): ?>
        <div class="alert alert-info">No users found.</div>
      <?php else: ?>
        <table class="table table-striped">
          <thead>
            <tr><th>ID</th><th>Name</th><th>Phone</th><th>Email</th><th>Address</th><th>Actions</th></tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td><?= htmlspecialchars($r['id']) ?></td>
                <td><?= htmlspecialchars($r['name']) ?></td>
                <td><?= htmlspecialchars($r['phone'] ?? '') ?></td>
                <td><?= htmlspecialchars($r['email'] ?? '') ?></td>
                <td><?= htmlspecialchars($r['address'] ?? '') ?></td>
                <td>
                  <a class="btn btn-sm btn-primary" href="<?= $url('admin/users/edit', ['id'=>$r['id']]) ?>">Edit</a>
                  <a class="btn btn-sm btn-danger" href="<?= $url('admin/users/delete', ['id'=>$r['id']]) ?>" onclick="return confirm('Delete user?');">Delete</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <?php if (($pages ?? 1) > 1): ?>
        <nav>
          <ul class="pagination">
            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>"><a class="page-link" href="?q=<?= urlencode($q ?? '') ?>&page=<?= $page-1 ?>">Previous</a></li>
            <?php for ($p=1;$p<=$pages;$p++): ?>
              <li class="page-item <?= $p==$page ? 'active' : '' ?>"><a class="page-link" href="?q=<?= urlencode($q ?? '') ?>&page=<?= $p ?>"><?= $p ?></a></li>
            <?php endfor; ?>
            <li class="page-item <?= ($page >= $pages) ? 'disabled' : '' ?>"><a class="page-link" href="?q=<?= urlencode($q ?? '') ?>&page=<?= $page+1 ?>">Next</a></li>
          </ul>
        </nav>
        <?php endif; ?>

      <?php endif; ?>
    </div>
  </div>
</section>

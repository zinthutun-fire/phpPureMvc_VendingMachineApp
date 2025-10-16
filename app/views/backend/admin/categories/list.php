<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Categories</h3>
    <a href="<?= $url('admin/categories/create') ?>" class="btn btn-primary">Create Category</a>
    </div>

    <form class="mb-3" method="get">
        <div class="input-group">
            <input type="text" name="q" class="form-control" placeholder="Search by name or description" value="<?= htmlspecialchars($q ?? '') ?>" />
            <button class="btn btn-outline-secondary" type="submit">Search</button>
        </div>
    </form>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (($categories ?? []) as $c): ?>
            <tr>
                <td><?= htmlspecialchars($c['id']) ?></td>
                <td><?= htmlspecialchars($c['name']) ?></td>
                <td><?= htmlspecialchars($c['descriptin'] ?? '') ?></td>
                <td>
          <a href="<?= $url('admin/categories/edit', ['id' => $c['id']]) ?>" class="btn btn-sm btn-secondary">Edit</a>
          <a href="<?= $url('admin/categories/delete', ['id' => $c['id']]) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete category?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php
    $total = $total ?? 0;
    $page = $page ?? 1;
    $limit = $limit ?? 10;
    $pages = max(1, (int)ceil($total / $limit));
    ?>
    <?php if ($pages > 1): ?>
    <nav>
      <ul class="pagination">
        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
          <a class="page-link" href="?q=<?= urlencode($q ?? '') ?>&page=<?= $page - 1 ?>">Previous</a>
        </li>
        <?php for ($p = 1; $p <= $pages; $p++): ?>
        <li class="page-item <?= $p == $page ? 'active' : '' ?>">
          <a class="page-link" href="?q=<?= urlencode($q ?? '') ?>&page=<?= $p ?>"><?= $p ?></a>
        </li>
        <?php endfor; ?>
        <li class="page-item <?= $page >= $pages ? 'disabled' : '' ?>">
          <a class="page-link" href="?q=<?= urlencode($q ?? '') ?>&page=<?= $page + 1 ?>">Next</a>
        </li>
      </ul>
    </nav>
    <?php endif; ?>
</div>

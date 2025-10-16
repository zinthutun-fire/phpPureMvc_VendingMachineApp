<section class="admin-content w-100">
  <div class="card">
    <div class="card-body">
      <h4>Customers</h4>
      <form class="row g-2 mb-3" method="get" action="<?php echo $url('admin/customers'); ?>">
        <div class="col-auto">
          <input name="q" class="form-control" placeholder="Search name, email or phone" value="<?php echo htmlspecialchars($q ?? ''); ?>">
        </div>
        <div class="col-auto">
          <button class="btn btn-primary">Search</button>
        </div>
      </form>
      <?php if (empty($rows)): ?>
        <div class="alert alert-info">No customers found.</div>
      <?php else: ?>
        <table class="table table-striped">
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Phone</th>
              <th>Email</th>
              <th>Address</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td><?php echo $r['id']; ?></td>
                <td><?php echo htmlspecialchars($r['name']); ?></td>
                <td><?php echo htmlspecialchars($r['phone'] ?? ''); ?></td>
                <td><?php echo htmlspecialchars($r['email'] ?? ''); ?></td>
                <td><?php echo htmlspecialchars($r['address'] ?? ''); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <?php if (!empty($pages) && $pages > 1): ?>
          <nav aria-label="Customers pagination">
            <ul class="pagination">
              <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                <a class="page-link" href="<?php echo $url('admin/customers') . '?page=' . max(1, $page - 1) . ($q ? '&q=' . urlencode($q) : ''); ?>">Previous</a>
              </li>
              <?php for ($i = 1; $i <= $pages; $i++): ?>
                <li class="page-item <?php echo ($i === $page) ? 'active' : ''; ?>"><a class="page-link" href="<?php echo $url('admin/customers') . '?page=' . $i . ($q ? '&q=' . urlencode($q) : ''); ?>"><?php echo $i; ?></a></li>
              <?php endfor; ?>
              <li class="page-item <?php echo ($page >= $pages) ? 'disabled' : ''; ?>">
                <a class="page-link" href="<?php echo $url('admin/customers') . '?page=' . min($pages, $page + 1) . ($q ? '&q=' . urlencode($q) : ''); ?>">Next</a>
              </li>
            </ul>
          </nav>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

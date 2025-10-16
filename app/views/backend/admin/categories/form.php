<div class="container mt-4">
    <h3><?= $category ? 'Edit Category' : 'Create Category' ?></h3>
    <?php if (!empty($errors ?? [])): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= $url($_SERVER['REQUEST_URI']) ?>">
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input id="name" name="name" class="form-control" value="<?= htmlspecialchars($category['name'] ?? '') ?>" required />
        </div>
        <div class="mb-3">
            <label for="descriptin" class="form-label">Description</label>
            <textarea id="descriptin" name="descriptin" class="form-control"><?= htmlspecialchars($category['descriptin'] ?? '') ?></textarea>
        </div>
        <div>
            <button class="btn btn-primary" type="submit"><?= $category ? 'Update' : 'Save' ?></button>
            <a class="btn btn-secondary" href="<?= $url('admin/categories') ?>">Cancel</a>
        </div>
    </form>
</div>

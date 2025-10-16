<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;

class AdminCategoriesController extends Controller
{
    public function index()
    {
        $this->requireRole('admin');
        $q = $_GET['q'] ?? null;
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;
        $categoryModel = new Category($this->config);
        $result = $categoryModel->paginate($q, $limit, $offset);
        $categories = $result['data'];
        $total = $result['total'];
        $this->render('backend/admin/categories/list', ['categories' => $categories, 'total' => $total, 'page' => $page, 'limit' => $limit, 'q' => $q]);
    }

    public function create()
    {
        $this->requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $descriptin = trim($_POST['descriptin'] ?? '');
            $errors = [];
            if ($name === '') { $errors[] = 'Name is required.'; }
            if (strlen($name) > 255) { $errors[] = 'Name must be 255 characters or less.'; }
            if (!empty($errors)) {
                $this->render('backend/admin/categories/form', ['category' => ['name' => $name, 'descriptin' => $descriptin], 'errors' => $errors]);
                return;
            }
            $categoryModel = new Category($this->config);
            $categoryModel->create(['name' => $name, 'descriptin' => $descriptin]);
            $this->redirect($this->url('admin/categories'));
            return;
        }
        $this->render('backend/admin/categories/form', ['category' => null]);
    }

    public function edit($id = null)
    {
        $this->requireRole('admin');
        if ($id === null) { $id = $_GET['id'] ?? null; }
        $categoryModel = new Category($this->config);
        $category = $categoryModel->find($id);
        if (!$category) { echo 'Not found'; return; }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $descriptin = trim($_POST['descriptin'] ?? '');
            $errors = [];
            if ($name === '') { $errors[] = 'Name is required.'; }
            if (strlen($name) > 255) { $errors[] = 'Name must be 255 characters or less.'; }
            if (!empty($errors)) {
                $this->render('backend/admin/categories/form', ['category' => ['id' => $id, 'name' => $name, 'descriptin' => $descriptin], 'errors' => $errors]);
                return;
            }
            $categoryModel->update($id, ['name' => $name, 'descriptin' => $descriptin]);
            $this->redirect($this->url('admin/categories'));
            return;
        }
        $this->render('backend/admin/categories/form', ['category' => $category]);
    }

    public function delete($id = null)
    {
        $this->requireRole('admin');
        if ($id === null) { $id = $_GET['id'] ?? null; }
        $categoryModel = new Category($this->config);
        if ($id) { $categoryModel->delete($id); }
        $this->redirect($this->url('admin/categories'));
    }
}

<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Utility;
use App\Models\Product;
use App\Models\Category;

class AdminProductController extends Controller
{
    public function index()
    {
        $this->requireRole('admin');
        $q = trim($_GET['q'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 5;
        $offset = ($page - 1) * $limit;
        $result = $this->productModel->paginate($q, $limit, $offset);
        $products = $result['data'];
        $total = $result['total'];
        $this->render('backend/admin/products/products', ['products' => $products, 'page' => $page, 'pages' => max(1,(int)ceil($total/$limit)), 'total' => $total, 'q' => $q]);
    }
    protected $productModel;
    protected $categoryModel;

    public function __construct($productModel, $categoryModel)
    {
        parent::__construct();
        $this->productModel = $productModel;
        $this->categoryModel = $categoryModel;
    }
    public function create()
    {
        $this->requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $price = $_POST['price'] ?? 0;
            $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;
            $errors = [];
            if ($name === '') { $errors[] = 'Name is required.'; }
            if (!is_numeric($price) || $price < 0) { $errors[] = 'Price must be a non-negative number.'; }
            if (!is_int($quantity) && !is_numeric($quantity)) { $errors[] = 'Quantity must be an integer.'; }
            if ($quantity < 0) { $errors[] = 'Quantity must be 0 or greater.'; }
            $images = [];
            $uploadErrors = [];

            // Normalize uploaded files (support single file or multiple)
            if (!empty($_FILES['images']) && isset($_FILES['images']['name'])) {
                $names = $_FILES['images']['name'];
                // if name is not an array, convert to single-element arrays
                if (!is_array($names)) {
                    $names = [$names];
                    $_FILES['images']['tmp_name'] = [$_FILES['images']['tmp_name']];
                    $_FILES['images']['error'] = [$_FILES['images']['error']];
                    $_FILES['images']['size'] = [$_FILES['images']['size']];
                    $_FILES['images']['type'] = [$_FILES['images']['type']];
                }

                foreach ($names as $key => $origName) {
                    if (empty($origName) || ($_FILES['images']['error'][$key] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                        continue;
                    }
                    $file = [
                        'name' => $origName,
                        'tmp_name' => $_FILES['images']['tmp_name'][$key] ?? null,
                        'error' => $_FILES['images']['error'][$key] ?? UPLOAD_ERR_NO_FILE,
                        'size' => $_FILES['images']['size'][$key] ?? 0,
                        'type' => $_FILES['images']['type'][$key] ?? ''
                    ];
                    $uploadedImage = Utility::uploadImage($file);
                    if ($uploadedImage) {
                        $images[] = $uploadedImage;
                    } else {
                        $uploadErrors[] = 'Failed to upload: ' . ($origName ?: 'unknown');
                    }
                }
            }

            if (!empty($uploadErrors)) {
                $errors = array_merge($errors, $uploadErrors);
            }
            if (!empty($errors)) {
                $categories = $this->categoryModel->all();
                $this->render('backend/admin/products/create', ['product' => ['name'=>$name,'description'=>$description,'price'=>$price,'quantity'=>$quantity,'categorys_id'=>$_POST['categorys_id'] ?? null], 'uploadErrors' => $uploadErrors, 'errors' => $errors, 'categories' => $categories]);
                return;
            }
            $this->productModel->create([
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'images' => empty($images) ? null : json_encode($images),
                'quantity' => $quantity,
                'categorys_id' => isset($_POST['categorys_id']) ? ($_POST['categorys_id'] ?: null) : null
            ]);
            $this->redirect($this->url('admin'));
        }
        $categories = $this->categoryModel->all();
        $this->render('backend/admin/products/create', ['product' => null, 'categories' => $categories]);
    }

    public function edit($id)
    {
        $this->requireRole('admin');
        $product = $this->productModel->find($id);

        if (!$product) {
            echo 'Not found';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $price = $_POST['price'] ?? 0;
            $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : null;
            $errors = [];
            if ($name === '') { $errors[] = 'Name is required.'; }
            if (!is_numeric($price) || $price < 0) { $errors[] = 'Price must be a non-negative number.'; }
            if ($quantity !== null && $quantity < 0) { $errors[] = 'Quantity must be 0 or greater.'; }
            $data = [
                'name' => $name,
                'description' => $description,
                'price' => $price,
            ];
            if ($quantity !== null) { $data['quantity'] = $quantity; }
            $uploadErrors = [];
            if (!empty($_FILES['images']) && isset($_FILES['images']['name'])) {
                // Determine whether user actually selected any new files (UPLOAD_ERR_OK)
                $namesCheck = $_FILES['images']['name'];
                $hasNew = false;
                if (!is_array($namesCheck)) {
                    // single file input
                    $err = $_FILES['images']['error'] ?? UPLOAD_ERR_NO_FILE;
                    if ($err === UPLOAD_ERR_OK && !empty($namesCheck)) { $hasNew = true; }
                } else {
                    foreach ($namesCheck as $k => $n) {
                        $err = $_FILES['images']['error'][$k] ?? UPLOAD_ERR_NO_FILE;
                        if ($err === UPLOAD_ERR_OK && !empty($n)) { $hasNew = true; break; }
                    }
                }

                if ($hasNew) {
                    // delete existing files first (if any)
                    $existing = json_decode($product['images'] ?? '[]', true) ?: [];
                    foreach ($existing as $ex) {
                        $path = __DIR__ . '/../../public/assets/images/' . $ex;
                        if (is_file($path)) {
                            @unlink($path);
                        }
                    }
                    // reset existing so we'll replace entirely with uploaded images
                    $existing = [];
                    $names = $_FILES['images']['name'];
                    if (!is_array($names)) {
                        $names = [$names];
                        $_FILES['images']['tmp_name'] = [$_FILES['images']['tmp_name']];
                        $_FILES['images']['error'] = [$_FILES['images']['error']];
                        $_FILES['images']['size'] = [$_FILES['images']['size']];
                        $_FILES['images']['type'] = [$_FILES['images']['type']];
                    }

                    foreach ($names as $key => $origName) {
                        if (empty($origName) || ($_FILES['images']['error'][$key] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                            continue;
                        }
                        $file = [
                            'name' => $origName,
                            'tmp_name' => $_FILES['images']['tmp_name'][$key] ?? null,
                            'error' => $_FILES['images']['error'][$key] ?? UPLOAD_ERR_NO_FILE,
                            'size' => $_FILES['images']['size'][$key] ?? 0,
                            'type' => $_FILES['images']['type'][$key] ?? ''
                        ];
                        $uploadedImage = Utility::uploadImage($file);
                        if ($uploadedImage) {
                            $existing[] = $uploadedImage;
                        } else {
                            $uploadErrors[] = 'Failed to upload: ' . ($origName ?: 'unknown');
                        }
                    }
                    // only set images field if we have at least one image
                    if (!empty($existing)) {
                        $data['images'] = json_encode($existing);
                    }
                }
            }

            if (!empty($uploadErrors)) {
                $errors = array_merge($errors, $uploadErrors);
            }
            if (!empty($errors)) {
                $categories = $this->categoryModel->all();
                $product['categorys_id'] = $_POST['categorys_id'] ?? $product['categorys_id'] ?? null;
                $this->render('backend/admin/products/create', ['product' => $product, 'uploadErrors' => $uploadErrors, 'errors' => $errors, 'categories' => $categories]);
                return;
            }
            $this->productModel->update($id, $data);
            $this->redirect($this->url('admin'));
        }

        $categories = $this->categoryModel->all();
        $this->render('backend/admin/products/create', ['product' => $product, 'categories' => $categories]);
    }

    public function delete($id)
    {
        $this->requireRole('admin');
        $this->productModel->delete($id);
        $this->redirect($this->url('admin'));
    }

    public function logout()
    {
        // allow admin to logout from admin panel
        unset($_SESSION['role']);
        if($this->requireRole('admin')){
            $this->redirect($this->url('/admin/login'));
            return;
        }else if($this->requireRole('user')){
            $this->redirect($this->url('/'));
            return;
        }
       
    }
}

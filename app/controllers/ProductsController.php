<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Category;

class ProductsController extends Controller
{
    public function index()
    {
        $category = isset($_GET['category']) ? trim($_GET['category']) : null;
        $categoryModel = new Category($this->config);
        $productModel = new Product($this->config);
        $categories = $categoryModel->all();
        if ($category !== null && $category !== '') {
            $products = $productModel->byCategory((int)$category);
            $selectedCategory = (int)$category;
        } else {
            $products = $productModel->all();
            $selectedCategory = null;
        }
        $firstMachine = \App\Models\Machine::first($this->config);
        $this->render('frontend/products/list', ['products' => $products, 'categories' => $categories, 'selectedCategory' => $selectedCategory, 'machine' => $firstMachine]);
    }

    public function show($id)
    {
        $productModel = new Product($this->config);
        $product = $productModel->find($id);
        if (!$product) {
            echo 'Product not found';
            return;
        }
        $this->render('frontend/products/show', ['product' => $product]);
    }
}

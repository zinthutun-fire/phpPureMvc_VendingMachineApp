<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Machine;

class ApiController extends Controller
{
    // GET /api/products/filter?category_id={id}
    public function productsFilter()
    {
        $this->requireJwt();
        header('Content-Type: application/json');
        $categoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
        $productModel = new Product($this->config);
        if ($categoryId > 0) {
            $products = $productModel->findByCategory($categoryId);
        } else {
            $products = [];
        }
        echo json_encode(['success' => true, 'data' => $products]);
    }
    protected function requireJwt()
    {
        $auth = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (str_starts_with($auth, 'Bearer ')) {
            $jwt = substr($auth, 7);
            $payload = \App\Core\JwtHelper::decode($jwt);
            if ($payload) {
                return $payload;
            }
        }
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // GET /api/products
    public function products()
    {
        $this->requireJwt();
        header('Content-Type: application/json');
        $productModel = new Product($this->config);
        $products = $productModel->all();
        echo json_encode(['products' => $products]);
    }

    // GET /api/categories
    public function categories()
    {
        $this->requireJwt();
        header('Content-Type: application/json');
        $categoryModel = new Category($this->config);
        $categories = $categoryModel->all();
        echo json_encode(['categories' => $categories]);
    }

    // GET /api/machines
    public function machines()
    {
        $this->requireJwt();
        header('Content-Type: application/json');
        $machineModel = new Machine($this->config);
        $machines = $machineModel->all();
        echo json_encode(['machines' => $machines]);
    }

    // GET /api/product/{id}
    public function product($id)
    {
        $this->requireJwt();
        header('Content-Type: application/json');
        $productModel = new Product($this->config);
        $product = $productModel->find($id);
        if ($product) {
            echo json_encode($product);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Product not found']);
        }
    }

    // POST /api/order
    public function order()
    {
        $payload = $this->requireJwt();
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }
        $input = json_decode(file_get_contents('php://input'), true);
        $items = $input['items'] ?? [];
        $payment = $input['payment'] ?? 'cash';
        $userId = $payload['user_id'] ?? null;
        if (empty($items) || !$userId) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing items or user_id']);
            return;
        }
        $pdo = \App\Core\Database::getPdo($this->config);
        $pdo->beginTransaction();
        try {
            $createdIds = [];
            $productModel = new Product($this->config);
            foreach ($items as $item) {
                $pid = (int)($item['product_id'] ?? 0);
                $qty = max(1, (int)($item['quantity'] ?? 1));
                $p = $productModel->find($pid);
                if (!$p) throw new \Exception('Product not found: ' . $pid);
                $available = (int)($p['quantity'] ?? 0);
                if ($qty > $available) throw new \Exception('Not enough stock for: ' . ($p['name'] ?? $pid));
                $totalPrice = $qty * floatval($p['price']);
                $stmt = $pdo->prepare('INSERT INTO transactions (quantity, total_price, users_id, products_id, payment_method, created_at) VALUES (:qty, :total, :user, :product, :payment, :created)');
                $stmt->execute([
                    ':qty' => $qty,
                    ':total' => $totalPrice,
                    ':user' => $userId,
                    ':product' => $pid,
                    ':payment' => $payment,
                    ':created' => date('Y-m-d H:i:s')
                ]);
                $createdIds[] = $pdo->lastInsertId();
                // decrement product quantity
                $newQty = max(0, $available - $qty);
                $u = $pdo->prepare('UPDATE products SET quantity = ? WHERE id = ?');
                $u->execute([$newQty, $pid]);
            }
            $pdo->commit();
            echo json_encode(['success' => true, 'order_ids' => $createdIds]);
        } catch (\Exception $e) {
            $pdo->rollBack();
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}

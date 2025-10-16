<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;

class CartController extends Controller
{
    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect($this->url('/'));
            return;
        }
        $productId = (int) ($_POST['product_id'] ?? 0);
        $qty = max(1, (int) ($_POST['quantity'] ?? 1));
        $productModel = new Product($this->config);
        $product = $productModel->find($productId);
        if (!$product) {
            $this->redirect($this->url('/'));
            return;
        }

        // simple session cart
        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId] += $qty;
        } else {
            $_SESSION['cart'][$productId] = $qty;
        }
        error_log('Cart: ' . print_r($_SESSION['cart'], true));

        // redirect back to referrer or product page
        $ref = $_SERVER['HTTP_REFERER'] ?? $this->url('products/show', ['id' => $productId]);
        header('Location: ' . $ref);
    }

    public function remove()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect($this->url('/'));
            return;
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        if ($productId && isset($_SESSION['cart'][$productId])) {
            unset($_SESSION['cart'][$productId]);
        }

        $ref = $_SERVER['HTTP_REFERER'] ?? $this->url('/');
        header('Location: ' . $ref);
    }

    public function checkout()
    {
        // GET: render checkout, POST: process transaction
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $cart = $_SESSION['cart'] ?? [];
            $items = [];
            $total = 0;
            $productModel = new Product($this->config);
            foreach ($cart as $pid => $qty) {
                $p = $productModel->find($pid);
                if (!$p) continue;
                $line = ['product' => $p, 'qty' => $qty, 'subtotal' => $qty * floatval($p['price'])];
                $total += $line['subtotal'];
                $items[] = $line;
            }
            $this->render('frontend/cart/checkout', ['items' => $items, 'total' => $total]);
            return;
        }

        // POST: save transactions
        $payment = $_POST['payment'] ?? 'cash';
        $postedQty = $_POST['qty'] ?? [];
        // Merge posted quantities into session cart
        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        foreach ($postedQty as $pid => $q) {
            $pid = (int)$pid;
            $q = max(1, (int)$q);
            if ($pid) {
                $_SESSION['cart'][$pid] = $q;
            }
        }

        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            $this->redirect($this->url('/'));
            return;
        }

        $pdo = \App\Core\Database::getPdo($this->config);
        $pdo->beginTransaction();
        try {
            $createdIds = [];
            $productModel = new Product($this->config);
            foreach ($cart as $pid => $qty) {
                $p = $productModel->find($pid);
                if (!$p) continue;
                $totalPrice = $qty * floatval($p['price']);
                $stmt = $pdo->prepare('INSERT INTO transactions (quantity, total_price, users_id, machine_id, products_id, created_at) VALUES (:qty, :total, :user, :machine, :product, :created)');
                $stmt->execute([
                    ':qty' => $qty,
                    ':total' => $totalPrice,
                    ':user' => $_SESSION['user_id'] ?? null,
                    ':machine' => null,
                    ':product' => $pid,
                    ':created' => date('Y-m-d H:i:s')
                ]);
                $createdIds[] = $pdo->lastInsertId();
            }
            $pdo->commit();
            // clear cart
            unset($_SESSION['cart']);
            // redirect to confirmation page with created transaction ids in query string
            $this->redirect($this->url('cart/confirmation') . '?ids=' . implode(',', $createdIds));
        } catch (\Exception $e) {
            $pdo->rollBack();
            echo 'Error processing transaction: ' . htmlspecialchars($e->getMessage());
        }
    }

    public function confirmation()
    {
        $ids = $_GET['ids'] ?? '';
        $idsArr = array_filter(array_map('intval', explode(',', $ids)));
        $pdo = \App\Core\Database::getPdo($this->config);
        $rows = [];
        if (!empty($idsArr)) {
            $in = implode(',', array_fill(0, count($idsArr), '?'));
            $stmt = $pdo->prepare('SELECT t.*, p.name AS product_name FROM transactions t LEFT JOIN products p ON p.id = t.products_id WHERE t.id IN (' . $in . ')');
            $stmt->execute($idsArr);
            $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }
        $this->render('frontend/cart/confirmation', ['rows' => $rows]);
    }

    public function updateQty()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }
        $pid = (int) ($_POST['product_id'] ?? 0);
        $qty = max(1, (int) ($_POST['quantity'] ?? 1));
        if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }
        if ($pid) {
            $_SESSION['cart'][$pid] = $qty;
        }
        $productModel = new Product($this->config);
        $p = $productModel->find($pid);
        $subtotal = $p ? $qty * floatval($p['price']) : 0;
        $total = 0;
        foreach ($_SESSION['cart'] as $id => $q) {
            $pp = $productModel->find($id);
            if (!$pp) continue;
            $total += $q * floatval($pp['price']);
        }
        echo json_encode(['subtotal' => $subtotal, 'total' => $total]);
    }
}

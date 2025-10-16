<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Machine;

class OrdersController extends Controller
{
    public function index()
    {
        // user order list
        $orders = Order::all($this->config);
        $this->render('frontend/orders/list', ['orders' => $orders]);
    }

    public function create()
    {
        $this->requireRole('user');
        $productModel = new Product($this->config);
        $products = $productModel->all();
        $selected = $_GET['product_id'] ?? null;

        // Prepare items for display. Behavior: show session cart items plus clicked product (if any).
        $items = [];
        $total = 0;

        // Start with session cart (may be empty)
        $cart = $_SESSION['cart'] ?? [];

        // If a single product was clicked via Buy, merge it into the cart (increment if present)
        if ($selected) {
            $selId = (int)$selected;
            if ($selId) {
                if (!isset($cart[$selId])) {
                    $cart[$selId] = 1;
                } else {
                    $cart[$selId] = max(1, (int)$cart[$selId] + 1);
                }
            }
        }

        // Build items list from the merged cart for display
        foreach ($cart as $pid => $qty) {
            $p = $productModel->find($pid);
            if (!$p) continue;
            $subtotal = $qty * floatval($p['price']);
            $items[] = ['product' => $p, 'qty' => $qty, 'subtotal' => $subtotal];
            $total += $subtotal;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $payment = $_POST['payment'] ?? 'cash';
            $postedQty = $_POST['qty'] ?? [];

            // If posted qtys exist, validate against DB without mutating session (so failed orders don't overwrite cart)
            if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }
            $tempCart = $_SESSION['cart'];
            $bad = [];
            foreach ($postedQty as $pid => $q) {
                $pid = (int)$pid;
                // ensure integer
                if ($pid <= 0) { continue; }
                if (!is_numeric($q) || (int)$q != $q) {
                    $bad[] = 'Invalid quantity for product ' . $pid;
                    continue;
                }
                $q = (int)$q;
                if ($q < 1) { $bad[] = 'Quantity must be at least 1 for product ' . $pid; continue; }
                $p = $productModel->find($pid);
                if (!$p) { $bad[] = 'Product not found: ' . $pid; continue; }
                $available = (int)($p['quantity'] ?? 0);
                if ($available > 0 && $q > $available) { $bad[] = 'Not enough stock for ' . ($p['name'] ?? $pid) . ' (available ' . $available . ')'; continue; }
                // write to temp cart only after validation
                $tempCart[$pid] = $q;
            }
            if (!empty($bad)) {
                // rebuild items and total and render form with error messages (do NOT update session)
                $items = [];
                $total = 0;
                $cart = $_SESSION['cart'] ?? [];
                foreach ($cart as $pid => $qty) {
                    $pp = $productModel->find($pid);
                    if (!$pp) continue;
                    $subtotal = $qty * floatval($pp['price']);
                    $items[] = ['product' => $pp, 'qty' => $qty, 'subtotal' => $subtotal];
                    $total += $subtotal;
                }
                $this->render('frontend/orders/form', ['products' => $products, 'selectedProductId' => $selected, 'items' => $items, 'total' => $total, 'error' => implode('\n', $bad)]);
                return;
            }
            // validation passed -> use tempCart as the source of truth for finalCart (do NOT persist to session yet)
            $finalCart = $tempCart;
            if ($selected) {
                $sid = (int)$selected;
                if ($sid) {
                    if (!isset($finalCart[$sid])) {
                        $finalCart[$sid] = 1;
                    } else {
                        // prefer explicit posted qty if available, otherwise increment
                        if (!isset($postedQty[$sid])) {
                            $finalCart[$sid] = max(1, (int)$finalCart[$sid] + 1);
                        }
                    }
                }
            }

            if (empty($finalCart)) {
                $this->redirect($this->url('/'));
                return;
            }

            $pdo = \App\Core\Database::getPdo($this->config);
            $pdo->beginTransaction();
            try {
                    // Ensure all requested product IDs exist
                    $missing = [];
                    foreach ($finalCart as $pid => $qty) {
                        $p = $productModel->find($pid);
                        if (!$p) { $missing[] = $pid; }
                    }
                    if (!empty($missing)) {
                        throw new \Exception('Some products were not found: ' . implode(', ', $missing));
                    }

                    // Validate stock availability first
                    foreach ($finalCart as $pid => $qty) {
                        $p = $productModel->find($pid);
                        $available = (int)($p['quantity'] ?? 0);
                        if ($qty > $available) {
                            throw new \Exception('Not enough stock for: ' . ($p['name'] ?? 'product ' . $pid));
                        }
                    }

                $createdIds = [];
                $firstMachine = Machine::first($this->config);
                foreach ($finalCart as $pid => $qty) {
                    $p = $productModel->find($pid);
                    if (!$p) continue;
                    $totalPrice = $qty * floatval($p['price']);
                    $stmt = $pdo->prepare('INSERT INTO transactions (quantity, total_price, users_id, machine_id, products_id, payment_method, created_at) VALUES (:qty, :total, :user, :machine, :product, :payment, :created)');
                    $stmt->execute([
                        ':qty' => $qty,
                        ':total' => $totalPrice,
                        ':user' => $_SESSION['user_id'] ?? null,
                        ':machine' => $firstMachine['id'] ?? null,
                        ':product' => $pid,
                        ':payment' => $payment,
                        ':created' => date('Y-m-d H:i:s')
                    ]);
                    $createdIds[] = $pdo->lastInsertId();

                    // decrement product quantity
                    $newQty = max(0, ((int)$p['quantity'] ?? 0) - $qty);
                    $u = $pdo->prepare('UPDATE products SET quantity = ? WHERE id = ?');
                    $u->execute([$newQty, $pid]);
                }
                $pdo->commit();
                // clear session cart once order created (we used the merged cart)
                unset($_SESSION['cart']);
                // redirect back to product list with success flag
                $this->redirect($this->url('products/index') . '?order_success=1');
                return;
            } catch (\Exception $e) {
                $pdo->rollBack();
                // Render form again with error message
                $error = $e->getMessage();
                // rebuild items and total (in case session changed)
                $items = [];
                $total = 0;
                if ($selected) {
                    $p = $productModel->find((int)$selected);
                    if ($p) { $items[] = ['product' => $p, 'qty' => 1, 'subtotal' => floatval($p['price'])]; $total = floatval($p['price']); }
                } else {
                    $cart = $_SESSION['cart'] ?? [];
                    foreach ($cart as $pid => $q) {
                        $pp = $productModel->find($pid);
                        if (!$pp) continue;
                        $subtotal = $q * floatval($pp['price']);
                        $items[] = ['product' => $pp, 'qty' => $q, 'subtotal' => $subtotal];
                        $total += $subtotal;
                    }
                }
                $this->render('frontend/orders/form', ['products' => $products, 'selectedProductId' => $selected, 'items' => $items, 'total' => $total, 'error' => $error]);
                return;
            }
        }

        $this->render('frontend/orders/form', ['products' => $products, 'selectedProductId' => $selected, 'items' => $items, 'total' => $total]);
    }

    public function accept($id = null)
    {
        // allow id via path ({id}) or query param (?id=)
        if ($id === null) {
            $id = $_GET['id'] ?? null;
        }
        if ($id === null) {
            echo "Missing order id";
            return;
        }
        // any user can accept their order for this demo (later we can restrict)
        Order::setStatus($id, 'accepted', $this->config);
        // redirect to orders list
        $this->redirect($this->url('orders'));
    }
}

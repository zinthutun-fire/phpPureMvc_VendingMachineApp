<?php
namespace App\Controllers;

use App\Core\Controller;

class AdminOrdersController extends Controller
{
    public function index()
    {
        $this->requireRole('admin');
    $pdo = \App\Core\Database::getPdo($this->config);
    $q = trim($_GET['q'] ?? '');
    $page = max(1, (int)($_GET['page'] ?? 1));
    $perPage = 10;
    $offset = ($page - 1) * $perPage;

    $where = '1=1';
    $params = [];
    if ($q !== '') {
        $where .= ' AND (p.name LIKE :q OR u.name LIKE :q)';
        $params[':q'] = '%' . $q . '%';
    }

    // total count
    $countSql = 'SELECT COUNT(*) FROM transactions t LEFT JOIN products p ON p.id = t.products_id LEFT JOIN users u ON u.id = t.users_id WHERE ' . $where;
    $countStmt = $pdo->prepare($countSql);
    $countStmt->execute($params);
    $total = (int)$countStmt->fetchColumn();
    $pages = max(1, (int)ceil($total / $perPage));

    $sql = 'SELECT t.id, t.quantity, t.total_price, t.payment_method, t.created_at, p.name AS product_name, u.name AS user_name
        FROM transactions t
        LEFT JOIN products p ON p.id = t.products_id
        LEFT JOIN users u ON u.id = t.users_id
        WHERE ' . $where . '
        ORDER BY t.created_at DESC
        LIMIT :limit OFFSET :offset';
    $stmt = $pdo->prepare($sql);
    foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
    $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
    $this->render('backend/admin/orders/list', ['rows' => $rows, 'page' => $page, 'pages' => $pages, 'total' => $total, 'q' => $q]);
    }

    public function show($id = null)
    {
        $this->requireRole('admin');
        if ($id === null) { $id = $_GET['id'] ?? null; }
        $pdo = \App\Core\Database::getPdo($this->config);
        $stmt = $pdo->prepare('SELECT t.*, p.name AS product_name, u.name AS user_name, u.phone AS user_phone FROM transactions t LEFT JOIN products p ON p.id = t.products_id LEFT JOIN users u ON u.id = t.users_id WHERE t.id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        if (!$row) { echo 'Not found'; return; }
        $this->render('backend/admin/orders/show', ['row' => $row]);
    }
}

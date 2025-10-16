<?php
namespace App\Controllers;

use App\Core\Controller;

class AdminProductHistoryController extends Controller
{
    public function index()
    {
        $this->requireRole('admin');
        $pdo = \App\Core\Database::getPdo($this->config);

        $q = trim($_GET['q'] ?? '');
        $productId = isset($_GET['product_id']) ? (int)$_GET['product_id'] : null;
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $where = '1=1';
        $params = [];
        if ($productId) {
            $where .= ' AND puh.products_id = :pid';
            $params[':pid'] = $productId;
        }
        if ($q !== '') {
            $where .= ' AND p.name LIKE :q';
            $params[':q'] = '%' . $q . '%';
        }

        $countSql = 'SELECT COUNT(*) FROM product_updated_history puh JOIN products p ON puh.products_id = p.id WHERE ' . $where;
        $countStmt = $pdo->prepare($countSql);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();
        $pages = max(1, (int)ceil($total / $perPage));

        $sql = 'SELECT puh.id, puh.products_id, puh.updated_quantity, puh.updated_qt_time, p.name as product_name FROM product_updated_history puh JOIN products p ON puh.products_id = p.id WHERE ' . $where . ' ORDER BY puh.updated_qt_time DESC LIMIT :limit OFFSET :offset';
        $stmt = $pdo->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v, is_int($v) ? \PDO::PARAM_INT : \PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $this->render('backend/admin/products/history', ['rows' => $rows, 'page' => $page, 'pages' => $pages, 'total' => $total, 'q' => $q, 'product_id' => $productId]);
    }
}

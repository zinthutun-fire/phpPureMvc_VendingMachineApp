<?php
namespace App\Controllers;

use App\Core\Controller;

class AdminCustomersController extends Controller
{
    public function index()
    {
        $this->requireRole('admin');
        $pdo = \App\Core\Database::getPdo($this->config);
        $q = trim($_GET['q'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        // Use named placeholders (avoid mixing positional ? with named :limit)
        $where = 'role_id = :role';
        $params = [':role' => 2];
        if ($q !== '') {
            $where .= ' AND (name LIKE :like OR email LIKE :like OR phone LIKE :like)';
            $params[':like'] = '%' . $q . '%';
        }

        // total
        $countSql = 'SELECT COUNT(*) FROM users WHERE ' . $where;
        $countStmt = $pdo->prepare($countSql);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();
        $pages = max(1, (int)ceil($total / $perPage));

        $sql = 'SELECT id, name, phone, email, address FROM users WHERE ' . $where . ' ORDER BY id DESC LIMIT :limit OFFSET :offset';
        $stmt = $pdo->prepare($sql);
        // bind named params
        foreach ($params as $name => $val) {
            $stmt->bindValue($name, $val, is_int($val) ? \PDO::PARAM_INT : \PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        $this->render('backend/admin/customers/list', ['rows' => $rows, 'page' => $page, 'pages' => $pages, 'total' => $total, 'q' => $q]);
    }
}

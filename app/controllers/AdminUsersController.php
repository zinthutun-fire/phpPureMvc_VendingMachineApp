<?php
namespace App\Controllers;

use App\Core\Controller;

class AdminUsersController extends Controller
{
    public function index()
    {
        $this->requireRole('admin');
        $pdo = \App\Core\Database::getPdo($this->config);
        $q = trim($_GET['q'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        // role_id = 1 for backend users
        $where = 'role_id = :role';
        $params = [':role' => 1];
        if ($q !== '') {
            $where .= ' AND (name LIKE :like OR email LIKE :like OR phone LIKE :like)';
            $params[':like'] = '%' . $q . '%';
        }

        $countSql = 'SELECT COUNT(*) FROM users WHERE ' . $where;
        $countStmt = $pdo->prepare($countSql);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();
        $pages = max(1, (int)ceil($total / $perPage));

        $sql = 'SELECT id, name, phone, email, address FROM users WHERE ' . $where . ' ORDER BY id DESC LIMIT :limit OFFSET :offset';
        $stmt = $pdo->prepare($sql);
        foreach ($params as $name => $val) {
            $stmt->bindValue($name, $val, is_int($val) ? \PDO::PARAM_INT : \PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        $this->render('backend/admin/users/list', ['rows' => $rows, 'page' => $page, 'pages' => $pages, 'total' => $total, 'q' => $q]);
    }

    public function create()
    {
        $this->requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $password = $_POST['password'] ?? '';
            $errors = [];
            if ($name === '') { $errors[] = 'Name is required.'; }
            if ($phone === '') { $errors[] = 'Phone is required.'; }
            if (strlen($name) > 255) { $errors[] = 'Name must be 255 characters or less.'; }
            if ($email !== '' && strlen($email) > 255) { $errors[] = 'Email must be 255 characters or less.'; }
            if ($password === '') { $errors[] = 'Password is required for new backend users.'; }
            if (!empty($errors)) {
                $this->render('backend/admin/users/form', ['user' => ['name'=>$name,'phone'=>$phone,'email'=>$email,'address'=>$address], 'errors' => $errors]);
                return;
            }

            // insert user (password hashed)
            $pdo = \App\Core\Database::getPdo($this->config);
            $hash = password_hash($password, PASSWORD_DEFAULT);
            try {
                $stmt = $pdo->prepare('INSERT INTO users (name, email, password, phone, address, role_id) VALUES (:name, :email, :password, :phone, :address, :role)');
                $stmt->execute([':name'=>$name, ':email'=>$email, ':password'=>$hash, ':phone'=>$phone, ':address'=>$address, ':role'=>1]);
                $this->redirect($this->url('admin/users'));
                return;
            } catch (\PDOException $ex) {
                $err = 'Database error: ' . $ex->getMessage();
                // Friendly message for duplicate key
                if (strpos($ex->getMessage(), '1062') !== false || stripos($ex->getMessage(), 'duplicate') !== false) {
                    $err = 'A record with the same unique field already exists.';
                }
                $this->render('backend/admin/users/form', ['user' => ['name'=>$name,'phone'=>$phone,'email'=>$email,'address'=>$address], 'errors' => [$err]]);
                return;
            }
            return;
        }
        $this->render('backend/admin/users/form', ['user' => null]);
    }

    public function edit($id = null)
    {
        $this->requireRole('admin');
        if ($id === null) { $id = $_GET['id'] ?? null; }
        $pdo = \App\Core\Database::getPdo($this->config);
        $stmt = $pdo->prepare('SELECT id, name, phone, email, address FROM users WHERE id = :id AND role_id = :role');
        $stmt->execute([':id' => $id, ':role' => 1]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);
        if (!$user) { echo 'Not found'; return; }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $password = $_POST['password'] ?? '';
            $errors = [];
            if ($name === '') { $errors[] = 'Name is required.'; }
            if ($phone === '') { $errors[] = 'Phone is required.'; }
            if (strlen($name) > 255) { $errors[] = 'Name must be 255 characters or less.'; }
            if ($email !== '' && strlen($email) > 255) { $errors[] = 'Email must be 255 characters or less.'; }
            if (!empty($errors)) {
                $this->render('backend/admin/users/form', ['user' => ['id'=>$id,'name'=>$name,'phone'=>$phone,'email'=>$email,'address'=>$address], 'errors' => $errors]);
                return;
            }
            // update
            try {
                if ($password !== '') {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare('UPDATE users SET name=:name, email=:email, password=:password, phone=:phone, address=:address WHERE id = :id AND role_id = :role');
                    $stmt->execute([':name'=>$name, ':email'=>$email, ':password'=>$hash, ':phone'=>$phone, ':address'=>$address, ':id'=>$id, ':role'=>1]);
                } else {
                    $stmt = $pdo->prepare('UPDATE users SET name=:name, email=:email, phone=:phone, address=:address WHERE id = :id AND role_id = :role');
                    $stmt->execute([':name'=>$name, ':email'=>$email, ':phone'=>$phone, ':address'=>$address, ':id'=>$id, ':role'=>1]);
                }
                $this->redirect($this->url('admin/users'));
                return;
            } catch (\PDOException $ex) {
                $err = 'Database error: ' . $ex->getMessage();
                if (strpos($ex->getMessage(), '1062') !== false || stripos($ex->getMessage(), 'duplicate') !== false) {
                    $err = 'A record with the same unique field already exists.';
                }
                $this->render('backend/admin/users/form', ['user' => ['id'=>$id,'name'=>$name,'phone'=>$phone,'email'=>$email,'address'=>$address], 'errors' => [$err]]);
                return;
            }
            return;
        }
        $this->render('backend/admin/users/form', ['user' => $user]);
    }

    public function delete($id = null)
    {
        $this->requireRole('admin');
        if ($id === null) { $id = $_GET['id'] ?? null; }
        if ($id) {
            $pdo = \App\Core\Database::getPdo($this->config);
            $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id AND role_id = :role');
            $stmt->execute([':id' => $id, ':role' => 1]);
        }
        $this->redirect($this->url('admin/users'));
    }
}

<?php
namespace App\Models;

use App\Core\Database;


class Product
{
    protected $config;

    public function __construct($config = [])
    {
        $this->config = $config;
    }

    protected function pdo()
    {
        return Database::getPdo($this->config);
    }

    // Get products by category ID
    public function findByCategory($categoryId)
    {
        $pdo = $this->pdo();
        $stmt = $pdo->prepare('SELECT * FROM products WHERE categorys_id = :category_id');
        $stmt->execute([':category_id' => $categoryId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function all()
    {
        $pdo = $this->pdo();
        $stmt = $pdo->query('SELECT * FROM products ORDER BY id DESC');
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Paginate and search products. Returns ['data'=>..., 'total'=>int]
     */
    public function paginate($q = null, $limit = 10, $offset = 0)
    {
        $pdo = $this->pdo();
        $params = [];
        $where = '';
        if ($q !== null && $q !== '') {
            $where = 'WHERE name LIKE :q OR description LIKE :q';
            $params[':q'] = '%' . $q . '%';
        }

        $stmt = $pdo->prepare("SELECT SQL_CALC_FOUND_ROWS * FROM products $where ORDER BY id DESC LIMIT :limit OFFSET :offset");
        foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
        $stmt->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, \PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $totalStmt = $pdo->query('SELECT FOUND_ROWS() as total');
        $total = (int)$totalStmt->fetch(\PDO::FETCH_ASSOC)['total'];
        return ['data' => $data, 'total' => $total];
    }

    public function find($id)
    {
        $pdo = $this->pdo();
        $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $pdo = $this->pdo();
        $name = $data['name'] ?? '';
        $description = $data['description'] ?? null;
        $price = $data['price'] ?? 0;
        $images = isset($data['images']) ? $data['images'] : null;
        $prduct_code = $data['prduct_code'] ?? uniqid('P');
        $categorys_id = $data['categorys_id'] ?? null;
        $quantity = isset($data['quantity']) ? (int)$data['quantity'] : 0;
        $stmt = $pdo->prepare('INSERT INTO products (name, description, price, images, prduct_code, categorys_id, quantity) VALUES (:name, :description, :price, :images, :prduct_code, :categorys_id, :quantity)');
        $stmt->execute([
            ':name' => $name,
            ':description' => $description,
            ':price' => $price,
            ':images' => $images,
            ':prduct_code' => $prduct_code,
            ':categorys_id' => $categorys_id,
            ':quantity' => $quantity
        ]);
        return $pdo->lastInsertId();
    }

    public function update($id, $data)
{
    $pdo = $this->pdo();
    $pdo->beginTransaction(); // Start transaction

    try {
        $name = $data['name'] ?? '';
        $description = $data['description'] ?? null;
        $price = $data['price'] ?? 0;
        $quantity = isset($data['quantity']) ? (int)$data['quantity'] : null;
        $categorys_id = isset($data['categorys_id']) ? $data['categorys_id'] : null;

        $fields = ['name = :name', 'description = :description', 'price = :price'];
        $params = [
            ':name' => $name,
            ':description' => $description,
            ':price' => $price,
            ':id' => $id
        ];

        if (isset($data['images'])) {
            $fields[] = 'images = :images';
            $params[':images'] = $data['images'];
        }
        if ($categorys_id !== null) {
            $fields[] = 'categorys_id = :categorys_id';
            $params[':categorys_id'] = $categorys_id;
        }
        if ($quantity !== null) {
            $fields[] = 'quantity = :quantity';
            $params[':quantity'] = $quantity;
        }

        // --- Update the product ---
        $sql = 'UPDATE products SET ' . implode(', ', $fields) . ' WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        // --- Insert into product_updated_history ---
        if ($quantity !== null) {
            $historySql = "
                INSERT INTO product_updated_history (products_id, updated_quantity, updated_qt_time, created_at)
                VALUES (:product_id, :updated_quantity, :updated_qt_time, :created_at)
            ";
            $historyStmt = $pdo->prepare($historySql);
            $historyStmt->execute([
                ':product_id' => $id,
                ':updated_quantity' => $quantity,
                ':updated_qt_time' => date('Y-m-d H:i:s'),
                ':created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        $pdo->commit(); // Commit all changes
        return true;

    } catch (\Exception $e) {
        $pdo->rollBack(); // Rollback on error
        throw $e; // Re-throw for logging or debugging
    }
    }

    public function delete($id)
    {
        $pdo = $this->pdo();
        $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Return products for a given category id
     */
    public function byCategory($categoryId)
    {
        $pdo = $this->pdo();
        $stmt = $pdo->prepare('SELECT * FROM products WHERE categorys_id = :cid ORDER BY id DESC');
        $stmt->execute([':cid' => $categoryId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}

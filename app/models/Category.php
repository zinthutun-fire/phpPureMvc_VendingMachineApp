<?php
namespace App\Models;

use App\Core\Database;


class Category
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

    public function all()
    {
        $pdo = $this->pdo();
        $stmt = $pdo->query('SELECT * FROM categorys ORDER BY id DESC');
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Paginate and search categories.
     * Returns ['data' => [...], 'total' => int]
     */
    public function paginate($q = null, $limit = 10, $offset = 0)
    {
        $pdo = $this->pdo();
        $params = [];
        $where = '';
        if ($q !== null && $q !== '') {
            $where = 'WHERE name LIKE :q OR descriptin LIKE :q';
            $params[':q'] = '%' . $q . '%';
        }

        $stmt = $pdo->prepare("SELECT SQL_CALC_FOUND_ROWS * FROM categorys $where ORDER BY id DESC LIMIT :limit OFFSET :offset");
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
        $stmt = $pdo->prepare('SELECT * FROM categorys WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $pdo = $this->pdo();
        $name = $data['name'] ?? '';
        $descriptin = $data['descriptin'] ?? null;
        $stmt = $pdo->prepare('INSERT INTO categorys (name, descriptin) VALUES (:name, :descriptin)');
        $stmt->execute([':name' => $name, ':descriptin' => $descriptin]);
        return $pdo->lastInsertId();
    }

    public function update($id, $data)
    {
        $pdo = $this->pdo();
        $name = $data['name'] ?? '';
        $descriptin = $data['descriptin'] ?? null;
        $stmt = $pdo->prepare('UPDATE categorys SET name = :name, descriptin = :descriptin WHERE id = :id');
        return $stmt->execute([':name' => $name, ':descriptin' => $descriptin, ':id' => $id]);
    }

    public function delete($id)
    {
        $pdo = $this->pdo();
        $stmt = $pdo->prepare('DELETE FROM categorys WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}

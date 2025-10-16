<?php
namespace App\Models;

use App\Core\Database;

class Order
{
    protected static function pdo($config = [])
    {
        return Database::getPdo($config);
    }

    public static function all($config = [])
    {
        $pdo = self::pdo($config);
    $stmt = $pdo->query('SELECT * FROM orders ORDER BY id DESC');
    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function create($data, $config = [])
    {
        $pdo = self::pdo($config);
    $stmt = $pdo->prepare('INSERT INTO orders (product_id, user_name, status) VALUES (:p, :u, :s)');
    $stmt->execute([':p' => $data['product_id'], ':u' => $data['user_name'], ':s' => $data['status'] ?? 'pending']);
        return $pdo->lastInsertId();
    }

    public static function find($id, $config = [])
    {
        $pdo = self::pdo($config);
    $stmt = $pdo->prepare('SELECT * FROM orders WHERE id = :id');
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public static function update($id, $data, $config = [])
    {
        $pdo = self::pdo($config);
        $stmt = $pdo->prepare('UPDATE orders SET product_id = :p, user_name = :u, status = :s WHERE id = :id');
        return $stmt->execute([':p' => $data['product_id'], ':u' => $data['user_name'], ':s' => $data['status'], ':id' => $id]);
    }

    public static function setStatus($id, $status, $config = [])
    {
        $pdo = self::pdo($config);
        $stmt = $pdo->prepare('UPDATE orders SET status = :s WHERE id = :id');
        return $stmt->execute([':s' => $status, ':id' => $id]);
    }
}

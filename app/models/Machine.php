<?php
namespace App\Models;

use App\Core\Database;

class Machine
{
    protected static function pdo($config = []) { return Database::getPdo($config); }

    public static function all($config = []) {
        $pdo = self::pdo($config);
        $stmt = $pdo->query('SELECT * FROM machines ORDER BY id DESC');
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function first($config = []) {
        $pdo = self::pdo($config);
        $stmt = $pdo->query('SELECT * FROM machines ORDER BY id ASC LIMIT 1');
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public static function find($id, $config = []) {
        $pdo = self::pdo($config);
        $stmt = $pdo->prepare('SELECT * FROM machines WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public static function create($data, $config = []) {
        $pdo = self::pdo($config);
        $name = $data['name'] ?? '';
        $location = $data['location'] ?? null;
        $stmt = $pdo->prepare('INSERT INTO machines (name, location) VALUES (:name, :location)');
        $stmt->execute([':name' => $name, ':location' => $location]);
        return $pdo->lastInsertId();
    }

    public static function update($id, $data, $config = []) {
        $pdo = self::pdo($config);
        $name = $data['name'] ?? '';
        $location = $data['location'] ?? null;
        $stmt = $pdo->prepare('UPDATE machines SET name = :name, location = :location WHERE id = :id');
        return $stmt->execute([':name' => $name, ':location' => $location, ':id' => $id]);
    }

    public static function delete($id, $config = []) {
        $pdo = self::pdo($config);
        $stmt = $pdo->prepare('DELETE FROM machines WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}

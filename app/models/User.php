<?php
namespace App\Models;

use App\Core\Database;

class User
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
    public function findByUsername($username)
    {
        $pdo = $this->pdo();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE name = :username LIMIT 1');
        $stmt->execute([':username' => $username]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
    public function create($data)
    {
        $pdo = $this->pdo();
        $stmt = $pdo->prepare('INSERT INTO users (name, password, phone) VALUES (:username, :password, :phone)');
        $stmt->execute([
            ':username' => $data['username'],
            ':password' => $data['password'],
            ':phone' => $data['phone']

        ]);
        return $pdo->lastInsertId();
    }
}

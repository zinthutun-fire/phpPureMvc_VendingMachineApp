<?php
// Usage: php scripts/init_db.php
require_once __DIR__ . '/../vendor/autoload.php';
use App\Core\Database;

$config = require __DIR__ . '/../config/config.php';
$dbConfig = $config['db'] ?? [];
$pdo = Database::getPdo(['db' => $dbConfig, 'driver' => $dbConfig['driver'] ?? 'mysql']);

$driver = $dbConfig['driver'] ?? 'mysql';

// Create products
$pdo->exec("CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
$count = $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
if ($count == 0) {
    $stmt = $pdo->prepare('INSERT INTO products (name, price) VALUES (:n, :p)');
    $stmt->execute([':n' => 'Seed product', ':p' => 4.99]);
}

// Create orders
$pdo->exec("CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_name VARCHAR(255),
    status VARCHAR(50) DEFAULT 'pending',
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
$count = $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
if ($count == 0) {
    $stmt = $pdo->prepare('INSERT INTO orders (product_id, user_name, status) VALUES (:p, :u, :s)');
    $stmt->execute([':p' => 1, ':u' => 'Alice', ':s' => 'pending']);
}

// Create users
$pdo->exec("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
$count = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
if ($count == 0) {
    $password = password_hash('adminpass', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (username, password, role) VALUES (:u, :p, :r)');
    $stmt->execute([':u' => 'admin', ':p' => $password, ':r' => 'admin']);
}

echo "MySQL database ensured (host={$dbConfig['host']}; dbname={$dbConfig['dbname']})\n";

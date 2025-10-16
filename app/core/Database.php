<?php
namespace App\Core;

class Database
{
    /** @var PDO|null */
    protected static $pdo = null;

    /**
     * Return a PDO instance. First call may provide config array with 'sqlite_path'.
     * If not provided, defaults to data/app.sqlite in repository root.
     *
     * @param array $config
     * @return PDO
     */
    public static function getPdo(array $config = [])
    {
        if (self::$pdo instanceof \PDO) {
            return self::$pdo;
        }

        $driver = $config['driver'] ?? ($config['db']['driver'] ?? 'mysql');

        if ($driver !== 'mysql') {
            throw new \RuntimeException('Only mysql driver is supported in this build. Update config/config.php to use mysql.');
        }

        $host = $config['db']['host'] ?? '';
        $port = $config['db']['port'] ?? '3306';
        $dbname = $config['db']['dbname'] ?? 'vending_machine';
        $user = $config['db']['user'] ?? 'root';
        $pass = $config['db']['pass'] ?? '';
        $charset = $config['db']['charset'] ?? 'utf8mb4';

        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";
        self::$pdo = new \PDO($dsn, $user, $pass, [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
        ]);

        return self::$pdo;
    }
}

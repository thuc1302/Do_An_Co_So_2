<?php

namespace App\Configs;

class PDO
{
    private $host = 'db'; // Tên service trong docker-compose
    private $dbName = 'teahouse_db';
    private $user = 'user';
    private $password = 'password';
    private $charset = 'utf8mb4';
    private $pdo;

    public function connect()
    {
        $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset={$this->charset}";
        $options = [
            \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $this->pdo = new \PDO($dsn, $this->user, $this->password, $options);
            return $this->pdo;
        } catch (\PDOException $e) {
            // Trong môi trường Production, nên log lỗi thay vì in ra
            die("Database connection failed: " . $e->getMessage());
        }
    }
}
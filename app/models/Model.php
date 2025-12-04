<?php

namespace App\Models;

use App\Configs\PDO;

class Model
{
    protected $db;
    protected $table = '';

    public function __construct()
    {
        $dbConnection = new PDO();
        $this->db = $dbConnection->connect();
    }

    // Phương thức giả định để lấy tất cả bản ghi
    public function findAll()
    {
        if (!$this->table) return [];
        $stmt = $this->db->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll();
    }
}
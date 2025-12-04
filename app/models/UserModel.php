<?php

namespace App\Models;

class UserModel extends Model
{
    protected $table = 'users'; // Tên bảng người dùng

    // Giả định thêm phương thức tìm kiếm cụ thể
    public function findByEmail(string $email)
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }
}
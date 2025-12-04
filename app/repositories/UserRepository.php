<?php

namespace App\Repositories;

use App\Models\UserModel;

class UserRepository
{
    protected $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    // Lấy tất cả người dùng
    public function getAll()
    {
        return $this->model->findAll();
    }

    // Tìm người dùng theo Email
    public function findByEmail(string $email)
    {
        return $this->model->findByEmail($email);
    }
    
    // Giả định thêm phương thức tạo người dùng
    public function create(array $data)
    {
        // Logic tạo người dùng (insert into DB)
    }
}
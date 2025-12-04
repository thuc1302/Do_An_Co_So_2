<?php

namespace App\Api;

use App\Controllers\UserController;

class UserApi
{
    protected $userController;

    public function __construct()
    {
        $this->userController = new UserController();
    }

    // Phương thức xử lý API đăng ký
    public function register()
    {
        // Giả sử có logic đọc request và gọi controller
        // return $this->userController->handleRegister();
    }

    // Phương thức xử lý API đăng nhập
    public function login()
    {
        // return $this->userController->handleLogin();
    }
}
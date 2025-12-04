<?php

namespace App\Controllers;

use App\Repositories\UserRepository;
use App\Helpers\Request;

class AuthController
{
    protected $userRepository;

    public function __construct()
    {
        // Khởi tạo Repository để giao tiếp với DB
        $this->userRepository = new UserRepository();
    }

    // Xử lý logic đăng ký
    public function handleRegister(Request $request)
    {
        // Lấy dữ liệu từ Request (email, password, name)
        // Kiểm tra dữ liệu hợp lệ
        // Gọi $this->userRepository->create($data)
        // Trả về phản hồi JSON hoặc chuyển hướng
    }

    // Xử lý logic đăng nhập
    public function handleLogin(Request $request)
    {
        // Lấy dữ liệu từ Request (email, password)
        // Kiểm tra user trong DB: $this->userRepository->findByEmailAndPassword()
        // Tạo session/cookie (sử dụng Helper\Cookie)
        // Chuyển hướng hoặc trả về phản hồi
    }

    // Xử lý logic đăng xuất
    public function handleLogout()
    {
        // Hủy session/xóa cookie
        // Chuyển hướng về trang login
    }
}
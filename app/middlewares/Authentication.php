<?php

namespace App\Middlewares;

use App\Helpers\Cookie;

class Authentication
{
    // Hàm kiểm tra xem user đã đăng nhập chưa
    public function handle()
    {
        $authToken = Cookie::get('auth_token');

        if (!$authToken) {
            // Chuyển hướng đến trang đăng nhập nếu chưa đăng nhập
            header('Location: /login.php');
            exit;
        }

        // Nếu đã đăng nhập, cho phép truy cập (có thể thêm logic xác thực token)
        return true;
    }
}
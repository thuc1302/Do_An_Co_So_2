<?php

namespace App\Helpers;

class Import
{
    // Hàm include file tĩnh (ví dụ: HTML component)
    public static function view(string $path, array $data = [])
    {
        // Trích xuất các biến để sử dụng trong view file
        extract($data);
        
        $fullPath = __DIR__ . "/../views/{$path}";
        
        if (file_exists($fullPath)) {
            require $fullPath;
        } else {
            // Xử lý lỗi nếu file view không tồn tại
            echo "Error: View file not found at {$fullPath}";
        }
    }
}
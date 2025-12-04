<?php

namespace App\Helpers;

class Request
{
    // Lấy tất cả dữ liệu POST
    public function post(string $key = null)
    {
        if ($key) {
            return $_POST[$key] ?? null;
        }
        return $_POST;
    }

    // Lấy tất cả dữ liệu GET
    public function get(string $key = null)
    {
        if ($key) {
            return $_GET[$key] ?? null;
        }
        return $_GET;
    }

    // Kiểm tra phương thức HTTP
    public function isMethod(string $method): bool
    {
        return strtoupper($_SERVER['REQUEST_METHOD']) === strtoupper($method);
    }
}
<?php

namespace App\Helpers;

class Cookie
{
    // Đọc giá trị cookie
    public static function get(string $name)
    {
        return $_COOKIE[$name] ?? null;
    }

    // Thiết lập cookie
    public static function set(string $name, string $value, int $expire = 3600, string $path = '/')
    {
        setcookie($name, $value, time() + $expire, $path);
    }

    // Xóa cookie
    public static function delete(string $name, string $path = '/')
    {
        self::set($name, '', -3600, $path);
    }
}
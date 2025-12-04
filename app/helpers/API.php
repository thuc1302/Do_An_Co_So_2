<?php

namespace App\Helpers;

class API
{
    // Trả về phản hồi JSON thành công
    public static function success($data = null, $message = 'Success', $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ]);
        exit;
    }

    // Trả về phản hồi JSON lỗi
    public static function error($message = 'Error', $statusCode = 400)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'error',
            'message' => $message,
        ]);
        exit;
    }
}
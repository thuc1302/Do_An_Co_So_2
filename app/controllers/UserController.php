<?php

namespace App\Controllers;

use App\Repositories\UserRepository;
use App\Helpers\Request;

class UserController
{
    protected $userRepository;

    public function __construct()
    {
        $this->userRepository = new UserRepository();
    }

    // Lấy thông tin user
    public function getProfile(int $userId)
    {
        // return $this->userRepository->findById($userId);
    }
}
<?php

namespace App\Middlewares;

class AuthMiddleware
{
    public static function checkAuth()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /sewacar/public/index.php?route=login');
            exit();
        }

        return true;
    }

    public static function checkAdmin()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            http_response_code(403);
            exit("Access Denied: Admin only");
        }

        return true;
    }

    public static function checkGuest()
    {
        if (isset($_SESSION['user_id'])) {
            header('Location: /sewacar/public/index.php?route=dashboard');
            exit();
        }

        return true;
    }
}

<?php

namespace App\Controllers;

class HomeController
{
    public function index()
    {
        if (isset($_SESSION['user_id'])) {
            if ($_SESSION['role'] === 'admin') {
                header('Location: /sewacar/public/index.php?route=admin/dashboard');
            } else {
                header('Location: /sewacar/public/index.php?route=user/dashboard');
            }
            exit();
        }

        header('Location: /sewacar/public/index.php?route=login');
        exit();
    }
}

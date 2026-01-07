<?php

namespace App\Controllers;

use App\Models\Car;
use App\Middlewares\AuthMiddleware;

class UserController
{
    private $carModel;

    public function __construct()
    {
        AuthMiddleware::checkAuth();
        $this->carModel = new Car();
    }

    public function dashboard()
    {
        $availableCars = $this->carModel->getAvailable();

        $data = [
            'availableCars' => $availableCars,
            'userInfo' => [
                'name' => $_SESSION['name'] ?? 'User',
                'email' => $_SESSION['email'] ?? ''
            ]
        ];

        $view = dirname(__DIR__) . '/views/user/dashboard.php';
        ob_start();
        include $view;
        return ob_get_clean();
    }

    public function browseCars()
    {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 10;
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';

        $filters = [];

        if (!empty($search)) {
            $cars = $this->carModel->search($search, $page, $perPage);
            $totalCars = $this->carModel->countSearch($search);
        } else {
            $filters = [
                'type' => isset($_GET['type']) ? trim($_GET['type']) : '',
                'status' => 'available',
                'min_price' => isset($_GET['min_price']) ? (int)$_GET['min_price'] : '',
                'max_price' => isset($_GET['max_price']) ? (int)$_GET['max_price'] : ''
            ];

            $cars = $this->carModel->getAll($page, $perPage, $filters);
            $totalCars = $this->carModel->countAll($filters);
        }

        $totalPages = ceil($totalCars / $perPage);

        $data = [
            'cars' => $cars,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalCars' => $totalCars,
            'search' => $search,
            'filters' => $filters
        ];

        $view = dirname(__DIR__) . '/views/user/browse-cars.php';
        ob_start();
        include $view;
        return ob_get_clean();
    }

    public function carDetail($id)
    {
        $car = $this->carModel->read($id);

        if (!$car) {
            return "Mobil tidak ditemukan";
        }

        $data = ['car' => $car];

        $view = dirname(__DIR__) . '/views/user/car-detail.php';
        ob_start();
        include $view;
        return ob_get_clean();
    }

    public function profile()
    {
        $data = [
            'user' => [
                'name' => $_SESSION['name'] ?? 'User',
                'email' => $_SESSION['email'] ?? '',
                'role' => $_SESSION['role'] ?? 'user'
            ]
        ];

        $view = dirname(__DIR__) . '/views/user/profile.php';
        ob_start();
        include $view;
        return ob_get_clean();
    }
}

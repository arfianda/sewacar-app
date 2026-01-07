<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\Car;
use App\Middlewares\AuthMiddleware;

class AdminController
{
    private $userModel;
    private $carModel;

    public function __construct()
    {
        AuthMiddleware::checkAdmin();
        $this->userModel = new User();
        $this->carModel = new Car();
    }

    public function dashboard()
    {
        $totalUsers = $this->userModel->countAll();
        $totalCars = $this->carModel->countAll();

        $latestUsers = $this->userModel->getAll(1, 5);
        $latestCars = $this->carModel->getAll(1, 5);

        $data = [
            'totalUsers' => $totalUsers,
            'totalCars' => $totalCars,
            'latestUsers' => $latestUsers,
            'latestCars' => $latestCars
        ];

        $view = dirname(__DIR__) . '/views/admin/dashboard.php';
        ob_start();
        include $view;
        return ob_get_clean();
    }

    // ===== USER MANAGEMENT =====

    public function users()
    {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 10;
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $role = isset($_GET['role']) ? trim($_GET['role']) : '';

        $users = $this->userModel->getAll($page, $perPage, $search, $role);
        $totalUsers = $this->userModel->countAll($search, $role);
        $totalPages = ceil($totalUsers / $perPage);

        $data = [
            'users' => $users,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalUsers' => $totalUsers,
            'search' => $search,
            'role' => $role
        ];

        $view = dirname(__DIR__) . '/views/admin/users.php';
        ob_start();
        include $view;
        return ob_get_clean();
    }

    public function userDetail($id)
    {
        $user = $this->userModel->getById($id);

        if (!$user) {
            return "User tidak ditemukan";
        }

        $data = ['user' => $user];

        $view = dirname(__DIR__) . '/views/admin/user-detail.php';
        ob_start();
        include $view;
        return ob_get_clean();
    }

    public function editUser($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $updateData = [
                'name' => isset($_POST['name']) ? trim($_POST['name']) : '',
                'email' => isset($_POST['email']) ? trim($_POST['email']) : '',
                'role' => isset($_POST['role']) ? trim($_POST['role']) : 'user'
            ];

            // Validasi
            if (empty($updateData['name']) || empty($updateData['email'])) {
                $_SESSION['error'] = "Nama dan email harus diisi";
                header('Location: /sewacar/public/index.php?route=admin/users/' . $id);
                exit();
            }

            // Cek email unik
            if ($this->userModel->emailExists($updateData['email'], $id)) {
                $_SESSION['error'] = "Email sudah digunakan user lain";
                header('Location: /sewacar/public/index.php?route=admin/users/' . $id);
                exit();
            }

            if ($this->userModel->update($id, $updateData)) {
                $_SESSION['success'] = "User berhasil diupdate";
                header('Location: /sewacar/public/index.php?route=admin/users');
                exit();
            } else {
                $_SESSION['error'] = "Gagal mengupdate user";
                header('Location: /sewacar/public/index.php?route=admin/users/' . $id);
                exit();
            }
        }

        return $this->userDetail($id);
    }

    public function deleteUser($id)
    {
        if ($id == $_SESSION['user_id']) {
            $_SESSION['error'] = "Tidak dapat menghapus user sendiri";
            header('Location: /sewacar/public/index.php?route=admin/users');
            exit();
        }

        if ($this->userModel->delete($id)) {
            $_SESSION['success'] = "User berhasil dihapus";
        } else {
            $_SESSION['error'] = "Gagal menghapus user";
        }

        header('Location: /sewacar/public/index.php?route=admin/users');
        exit();
    }

    // ===== CAR MANAGEMENT =====

    public function cars()
    {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 10;

        $filters = [
            'brand' => isset($_GET['brand']) ? trim($_GET['brand']) : '',
            'type' => isset($_GET['type']) ? trim($_GET['type']) : '',
            'status' => isset($_GET['status']) ? trim($_GET['status']) : '',
            'min_price' => isset($_GET['min_price']) ? (int)$_GET['min_price'] : '',
            'max_price' => isset($_GET['max_price']) ? (int)$_GET['max_price'] : '',
            'year' => isset($_GET['year']) ? (int)$_GET['year'] : ''
        ];

        $cars = $this->carModel->getAll($page, $perPage, $filters);
        $totalCars = $this->carModel->countAll($filters);
        $totalPages = ceil($totalCars / $perPage);

        $data = [
            'cars' => $cars,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalCars' => $totalCars,
            'filters' => $filters
        ];

        $view = dirname(__DIR__) . '/views/admin/cars.php';
        ob_start();
        include $view;
        return ob_get_clean();
    }

    public function createCar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $carData = [
                'brand' => isset($_POST['brand']) ? trim($_POST['brand']) : '',
                'model' => isset($_POST['model']) ? trim($_POST['model']) : '',
                'year' => isset($_POST['year']) ? (int)$_POST['year'] : '',
                'type' => isset($_POST['type']) ? trim($_POST['type']) : '',
                'price_per_day' => isset($_POST['price_per_day']) ? (float)$_POST['price_per_day'] : 0,
                'seats' => isset($_POST['seats']) ? (int)$_POST['seats'] : 0,
                'transmission' => isset($_POST['transmission']) ? trim($_POST['transmission']) : '',
                'fuel' => isset($_POST['fuel']) ? trim($_POST['fuel']) : '',
                'status' => isset($_POST['status']) ? trim($_POST['status']) : 'available'
            ];

            if (empty($carData['brand']) || empty($carData['model']) || empty($carData['year'])) {
                $_SESSION['error'] = "Brand, model, dan tahun harus diisi";
                header('Location: /sewacar/public/index.php?route=admin/cars/create');
                exit();
            }

            if ($this->carModel->create($carData)) {
                $_SESSION['success'] = "Mobil berhasil ditambahkan";
                header('Location: /sewacar/public/index.php?route=admin/cars');
                exit();
            } else {
                $_SESSION['error'] = "Gagal menambahkan mobil";
                header('Location: /sewacar/public/index.php?route=admin/cars/create');
                exit();
            }
        }

        $view = dirname(__DIR__) . '/views/admin/create-car.php';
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

        $view = dirname(__DIR__) . '/views/admin/car-detail.php';
        ob_start();
        include $view;
        return ob_get_clean();
    }

    public function editCar($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $updateData = [
                'brand' => isset($_POST['brand']) ? trim($_POST['brand']) : '',
                'model' => isset($_POST['model']) ? trim($_POST['model']) : '',
                'year' => isset($_POST['year']) ? (int)$_POST['year'] : '',
                'type' => isset($_POST['type']) ? trim($_POST['type']) : '',
                'price_per_day' => isset($_POST['price_per_day']) ? (float)$_POST['price_per_day'] : 0,
                'seats' => isset($_POST['seats']) ? (int)$_POST['seats'] : 0,
                'transmission' => isset($_POST['transmission']) ? trim($_POST['transmission']) : '',
                'fuel' => isset($_POST['fuel']) ? trim($_POST['fuel']) : '',
                'status' => isset($_POST['status']) ? trim($_POST['status']) : 'available'
            ];

            if ($this->carModel->update($id, $updateData)) {
                $_SESSION['success'] = "Mobil berhasil diupdate";
                header('Location: /sewacar/public/index.php?route=admin/cars');
                exit();
            } else {
                $_SESSION['error'] = "Gagal mengupdate mobil";
                header('Location: /sewacar/public/index.php?route=admin/cars/' . $id);
                exit();
            }
        }

        return $this->carDetail($id);
    }

    public function deleteCar($id)
    {
        if ($this->carModel->delete($id)) {
            $_SESSION['success'] = "Mobil berhasil dihapus";
        } else {
            $_SESSION['error'] = "Gagal menghapus mobil";
        }

        header('Location: /sewacar/public/index.php?route=admin/cars');
        exit();
    }
}

<?php

namespace App\Controllers;

use App\Models\User;
use App\Middlewares\AuthMiddleware;

class AuthController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function loginPage()
    {
        AuthMiddleware::checkGuest();

        $view = dirname(__DIR__) . '/views/login.php';
        ob_start();
        include $view;
        return ob_get_clean();
    }

    public function login()
    {
        AuthMiddleware::checkGuest();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = isset($_POST['email']) ? trim($_POST['email']) : '';
            $password = isset($_POST['password']) ? trim($_POST['password']) : '';

            if (empty($email) || empty($password)) {
                $_SESSION['error'] = "Email dan password harus diisi";
                header('Location: /sewacar/public/index.php?route=login');
                exit();
            }

            if ($this->userModel->login($email, $password)) {
                $_SESSION['success'] = "Login berhasil";

                if ($_SESSION['role'] === 'admin') {
                    header('Location: /sewacar/public/index.php?route=admin/dashboard');
                } else {
                    header('Location: /sewacar/public/index.php?route=user/dashboard');
                }
                exit();
            } else {
                $_SESSION['error'] = "Email atau password salah";
                header('Location: /sewacar/public/index.php?route=login');
                exit();
            }
        }

        return $this->loginPage();
    }

    public function registerPage()
    {
        AuthMiddleware::checkGuest();

        $view = dirname(__DIR__) . '/views/register.php';
        ob_start();
        include $view;
        return ob_get_clean();
    }

    public function register()
    {
        AuthMiddleware::checkGuest();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = isset($_POST['name']) ? trim($_POST['name']) : '';
            $email = isset($_POST['email']) ? trim($_POST['email']) : '';
            $password = isset($_POST['password']) ? trim($_POST['password']) : '';
            $confirmPassword = isset($_POST['confirm_password']) ? trim($_POST['confirm_password']) : '';

            if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {
                $_SESSION['error'] = "Semua field harus diisi";
                header('Location: /sewacar/public/index.php?route=register');
                exit();
            }

            if ($password !== $confirmPassword) {
                $_SESSION['error'] = "Password dan konfirmasi password tidak sama";
                header('Location: /sewacar/public/index.php?route=register');
                exit();
            }

            if ($this->userModel->emailExists($email)) {
                $_SESSION['error'] = "Email sudah terdaftar";
                header('Location: /sewacar/public/index.php?route=register');
                exit();
            }

            if ($this->userModel->register($name, $email, $password, 'user')) {
                $_SESSION['success'] = "Registrasi berhasil, silakan login";
                header('Location: /sewacar/public/index.php?route=login');
                exit();
            } else {
                $_SESSION['error'] = "Terjadi kesalahan saat registrasi";
                header('Location: /sewacar/public/index.php?route=register');
                exit();
            }
        }

        return $this->registerPage();
    }

    public function logout()
    {
        $this->userModel->logout();
        $_SESSION['success'] = "Logout berhasil";
        header('Location: /sewacar/public/index.php?route=login');
        exit();
    }
}

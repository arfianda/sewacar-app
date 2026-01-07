<?php

session_start();

// Include helpers
require_once dirname(__DIR__) . '/app/helpers.php';

// Autoload
require_once dirname(__DIR__) . '/app/config/Autoloader.php';
App\Config\Autoloader::register();

use App\Config\Router;

// Initialize Router
$router = new Router();

// ===== PUBLIC ROUTES =====
$router->get('/', 'HomeController', 'index');
$router->get('login', 'AuthController', 'loginPage');
$router->post('login', 'AuthController', 'login');
$router->get('register', 'AuthController', 'registerPage');
$router->post('register', 'AuthController', 'register');
$router->get('logout', 'AuthController', 'logout');

// ===== ADMIN ROUTES =====
$router->get('admin/dashboard', 'AdminController', 'dashboard');

// Admin Users Management
$router->get('admin/users', 'AdminController', 'users');
$router->get('admin/users/{id}', 'AdminController', 'userDetail');
$router->post('admin/users/{id}', 'AdminController', 'editUser');
$router->get('admin/users/{id}/delete', 'AdminController', 'deleteUser');

// Admin Cars Management
$router->get('admin/cars', 'AdminController', 'cars');
$router->get('admin/cars/create', 'AdminController', 'createCar');
$router->post('admin/cars', 'AdminController', 'createCar');
$router->get('admin/cars/{id}', 'AdminController', 'carDetail');
$router->post('admin/cars/{id}', 'AdminController', 'editCar');
$router->get('admin/cars/{id}/delete', 'AdminController', 'deleteCar');

// ===== USER ROUTES =====
$router->get('user/dashboard', 'UserController', 'dashboard');
$router->get('user/cars', 'UserController', 'browseCars');
$router->get('user/cars/{id}', 'UserController', 'carDetail');
$router->get('user/profile', 'UserController', 'profile');

// Dispatch Router
echo $router->dispatch();

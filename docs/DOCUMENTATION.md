# Sewacar Application - Dokumentasi Lengkap

## 📋 Daftar File & Folder

### Root Level

```
sewacar/
├── .htaccess                   ← URL Rewriting untuk routing
├── API.md                      ← Dokumentasi API lengkap
├── README-APP.md               ← Penjelasan struktur app
├── README.md                   ← Original project README
├── SETUP.md                    ← Panduan setup & instalasi
├── style-guide.md              ← Style guide original project
│
├── app/                        ← Aplikasi PHP (MVC)
│   ├── config/
│   │   ├── Autoloader.php      ← PSR-4 Autoloader
│   │   ├── Database.php        ← Koneksi PDO
│   │   └── Router.php          ← Modular Router dengan Dynamic Routes
│   │
│   ├── controllers/
│   │   ├── HomeController.php
│   │   ├── AuthController.php  ← Login & Register
│   │   ├── AdminController.php ← CRUD Users & Cars + Filtering
│   │   └── UserController.php  ← User Dashboard & Browse
│   │
│   ├── models/
│   │   ├── User.php            ← User CRUD + Pagination + Filter
│   │   └── Car.php             ← Car CRUD + Advanced Filtering + Search
│   │
│   ├── middlewares/
│   │   └── AuthMiddleware.php  ← Authentication & Authorization
│   │
│   ├── views/
│   │   ├── login.php           ← Login page
│   │   ├── register.php        ← Register page
│   │   │
│   │   ├── admin/
│   │   │   ├── dashboard.php        ← Admin overview
│   │   │   ├── users.php            ← User list (pagination + filter)
│   │   │   ├── user-detail.php      ← Edit user
│   │   │   ├── cars.php             ← Car list (pagination + filter)
│   │   │   ├── create-car.php       ← Create car form
│   │   │   └── car-detail.php       ← Edit car
│   │   │
│   │   └── user/
│   │       ├── dashboard.php        ← User dashboard
│   │       ├── browse-cars.php      ← Browse cars (search + filter + pagination)
│   │       ├── car-detail.php       ← Car detail
│   │       └── profile.php          ← User profile
│   │
│   └── helpers.php             ← Utility functions
│
├── public/                     ← Web root folder
│   ├── .htaccess               ← URL Rewriting rules
│   └── index.php               ← Entry point aplikasi
│
├── storage/
│   ├── logs/                   ← Folder untuk logging
│   └── sessions/               ← Folder untuk session files
│
├── database/
│   └── sewacar_app.sql           ← Database schema & demo data
│
├── assets/                     ← Original project assets
│   ├── css/
│   ├── images/
│   └── js/
│
└── [Original HTML files]
    ├── index.html
    ├── index.txt
    └── [other files]
```

---

## 🔑 Fitur Utama

### 1. Modular Routing (MVC Architecture)

- **File:** `app/config/Router.php`
- **Features:**
  - Dynamic routing dengan parameter `{id}`
  - HTTP Methods: GET, POST, PUT, DELETE
  - Route dispatcher
  - 404 handling

**Routes:**

```
GET  /login              → AuthController@loginPage
POST /login              → AuthController@login
GET  /register           → AuthController@registerPage
POST /register           → AuthController@register
GET  /logout             → AuthController@logout

GET  /admin/dashboard    → AdminController@dashboard
GET  /admin/users        → AdminController@users (pagination + filter)
GET  /admin/users/{id}   → AdminController@userDetail
POST /admin/users/{id}   → AdminController@editUser
GET  /admin/users/{id}/delete
GET  /admin/cars         → AdminController@cars (pagination + filter)
POST /admin/cars         → AdminController@createCar
GET  /admin/cars/{id}    → AdminController@carDetail
POST /admin/cars/{id}    → AdminController@editCar
GET  /admin/cars/{id}/delete

GET  /user/dashboard     → UserController@dashboard
GET  /user/cars          → UserController@browseCars (search + filter + pagination)
GET  /user/cars/{id}     → UserController@carDetail
GET  /user/profile       → UserController@profile
```

---

### 2. Sistem Login & Role-Based Access

- **File:**
  - `app/controllers/AuthController.php`
  - `app/middlewares/AuthMiddleware.php`
  - `app/models/User.php`
- **Features:**
  - Registration dengan validasi
  - Login dengan bcrypt password hashing
  - Session management
  - Role-based access control (Admin/User)
  - Automatic redirect based on role

**Credentials Demo:**

- Admin: `admin@sewacar.com` / `password123`
- User: `user@sewacar.com` / `password123`

---

### 3. CRUD Operations

#### User Management (Admin Panel)

- **File:** `app/controllers/AdminController.php`
- **Model:** `app/models/User.php`

**Operations:**

```php
// CREATE
$userModel->register($name, $email, $password, $role);

// READ (Single & Multiple)
$userModel->getById($id);
$userModel->getAll($page, $perPage, $search, $role);

// UPDATE
$userModel->update($id, $data);

// DELETE
$userModel->delete($id);

// HELPER
$userModel->emailExists($email, $excludeId);
$userModel->countAll($search, $role);
```

#### Car Management (Admin Panel)

- **File:** `app/controllers/AdminController.php`
- **Model:** `app/models/Car.php`

**Operations:**

```php
// CREATE
$carModel->create($data);

// READ (Single & Multiple)
$carModel->read($id);
$carModel->getAll($page, $perPage, $filters);

// UPDATE
$carModel->update($id, $data);

// DELETE
$carModel->delete($id);

// SEARCH & FILTER
$carModel->search($keyword, $page, $perPage);
$carModel->countSearch($keyword);
$carModel->getAvailable();
```

---

### 4. Filter & Advanced Search

#### User Filter (Admin Panel)

- Cari by nama atau email
- Filter by role (admin/user)

**URL Example:**

```
GET /admin/users?search=john&role=admin&page=1
```

#### Car Filter (Admin & User)

- Filter by brand (text search)
- Filter by type: SUV, Sedan, MPV, Hatchback
- Filter by status: available, rented, maintenance
- Filter by price range (min-max)
- Filter by year
- Advanced search (keyword dalam brand, model, type)

**URL Example (Admin):**

```
GET /admin/cars?page=1&brand=Toyota&type=SUV&status=available&min_price=300000&max_price=500000
```

**URL Example (User):**

```
GET /user/cars?page=1&search=toyota&type=SUV&min_price=0&max_price=500000
```

---

### 5. Pagination

- **Default:** 10 items per page
- **Navigation:** First, Previous, Page Numbers, Next, Last
- **Preserved Filter:** Filter tetap aktif saat navigasi halaman
- **Query String:** `?page=1&search=keyword&filter=value`

**Implementation:**

```php
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 10;
$offset = ($page - 1) * $perPage;

$items = $model->getAll($page, $perPage, $filters);
$totalItems = $model->countAll($filters);
$totalPages = ceil($totalItems / $perPage);
```

---

## 🗄️ Database Structure

### Tabel: `users`

```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL (BCRYPT HASHED),
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Tabel: `cars`

```sql
CREATE TABLE cars (
    id INT PRIMARY KEY AUTO_INCREMENT,
    brand VARCHAR(100) NOT NULL,
    model VARCHAR(100) NOT NULL,
    year INT NOT NULL,
    type VARCHAR(50) NOT NULL,
    price_per_day DECIMAL(10, 2) NOT NULL,
    seats INT NOT NULL,
    transmission VARCHAR(50) NOT NULL,
    fuel VARCHAR(50) NOT NULL,
    status ENUM('available', 'rented', 'maintenance') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_type (type),
    INDEX idx_brand (brand)
);
```

---

## 🔧 OOP Implementation

### Autoloader (PSR-4)

```php
// app/config/Autoloader.php
App\Config\Autoloader::register();

// Automatic namespace to file mapping
// Example: App\Models\User → app/models/User.php
```

### Controller Pattern

```php
namespace App\Controllers;

class UserController {
    private $model;

    public function __construct() {
        $this->model = new User();
    }

    public function list() {
        // Business logic
    }
}
```

### Model Pattern (Database Access Layer)

```php
namespace App\Models;

class User {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getPDO();
    }

    public function getAll(...) {
        // PDO Prepared statements
    }
}
```

### Middleware Pattern (Authentication)

```php
namespace App\Middlewares;

class AuthMiddleware {
    public static function checkAuth() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit();
        }
    }
}
```

---

## 🚀 Cara Menggunakan

### 1. Setup Database

```bash
# Import SQL ke database
mysql -u root -p sewacar_app < database/sewacar_app.sql
```

### 2. Konfigurasi Database Connection

Edit `app/config/Database.php`:

```php
private $host = 'localhost';
private $db = 'sewacar_app';
private $user = 'root';
private $password = '';
```

### 3. Akses Aplikasi

```
Browser: http://localhost/sewacar/public/index.php?route=login

Atau dengan .htaccess:
Browser: http://localhost/sewacar/login
```

### 4. Login

- Admin: admin@sewacar.com / password123
- User: user@sewacar.com / password123

---

## 📚 Helper Functions

File: `app/helpers.php`

**String Functions:**

```php
sanitize($string)              // XSS Prevention
truncate($string, $length)     // Truncate with ellipsis
formatCurrency($number)        // Format to Rp
formatDate($date)              // Format to Indonesian date
```

**Validation Functions:**

```php
isValidEmail($email)           // Validate email
isStrongPassword($password)    // Validate password strength
isValidPhone($phone)           // Validate phone (ID format)
```

**HTTP Functions:**

```php
getMethod()                    // Get request method
isPost() / isGet()             // Check method
getQuery($key, $default)       // Get GET parameter
getPost($key, $default)        // Get POST parameter
redirect($url, $code)          // HTTP redirect
```

**Session Functions:**

```php
setSession($key, $value)       // Set session
getSession($key, $default)     // Get session
hasSession($key)               // Check session exists
flashMessage($type, $message)  // Flash message
getFlashMessage($type)         // Get and clear flash message
```

**Pagination Helper:**

```php
calculatePagination($page, $total, $perPage)  // Calculate pagination data
```

---

## 🔒 Security Features

### Implemented:

- ✅ Password hashing (BCRYPT)
- ✅ Prepared Statements (SQL Injection Prevention)
- ✅ Session-based authentication
- ✅ Role-based access control
- ✅ Input sanitization
- ✅ .htaccess security rules

### For Production (Not Yet):

- ⚠️ HTTPS/SSL
- ⚠️ CSRF token
- ⚠️ Rate limiting
- ⚠️ Input validation stricter
- ⚠️ Logging & monitoring
- ⚠️ Database backup strategy

---

## 📖 Dokumentasi Tambahan

1. **SETUP.md** - Panduan instalasi & setup lengkap
2. **README-APP.md** - Penjelasan struktur folder & fitur
3. **API.md** - Dokumentasi lengkap semua endpoint
4. **app/helpers.php** - Dokumentasi inline helper functions

---

## 🛠️ Maintenance & Tips

### Adding New Route

```php
// In public/index.php
$router->get('path/to/route', 'ControllerName', 'methodName');
```

### Adding New Model

```php
// app/models/NewModel.php
namespace App\Models;

class NewModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getPDO();
    }

    // CRUD methods
}
```

### Adding New Controller

```php
// app/controllers/NewController.php
namespace App\Controllers;

class NewController {
    // Methods
}
```

### Database Queries

```php
// Always use prepared statements
$query = "SELECT * FROM users WHERE id = :id";
$stmt = $this->db->prepare($query);
$stmt->execute([':id' => $id]);
```

---

## 📊 Statistics

| Item             | Count             |
| ---------------- | ----------------- |
| Controllers      | 4                 |
| Models           | 2                 |
| Middlewares      | 1                 |
| Views            | 12                |
| Routes           | 19                |
| Helper Functions | 25+               |
| Database Tables  | 2                 |
| Demo Data        | 12 cars + 2 users |

---

## 🎓 Learning Path

1. Start with `.htaccess` - understand URL rewriting
2. Study `app/config/Router.php` - understand routing
3. Study `app/config/Database.php` - understand database connection
4. Study Model classes - understand database operations
5. Study Controller classes - understand business logic
6. Study Views - understand template rendering
7. Study AuthMiddleware - understand access control
8. Study routes in `public/index.php` - understand mapping

---

## 📞 Support & References

- **PHP Manual:** https://www.php.net/manual/
- **PDO Guide:** https://www.php.net/manual/en/book.pdo.php
- **MySQL Docs:** https://dev.mysql.com/doc/
- **.htaccess Reference:** https://httpd.apache.org/docs/2.4/mod/mod_rewrite.html

---

**Version:** 1.0.0  
**Last Updated:** 2026-01-06  
**Created by:** AI Assistant (Copilot)

# Quick Reference Card

## 🚀 QUICK START (5 MINUTES)

### 1. Setup Database

```bash
# Import schema
mysql -u root -p sewacar_app < database/sewacar_app.sql
```

### 2. Configure Database

Edit `app/config/Database.php`:

```php
private $host = 'localhost';
private $db = 'sewacar_app';
private $user = 'root';
private $password = '';
```

### 3. Enable mod_rewrite

```bash
a2enmod rewrite
sudo service apache2 restart
```

### 4. Access Application

```
http://localhost/sewacar/login
```

### 5. Login

- **Admin:** admin@sewacar.com / password123
- **User:** user@sewacar.com / password123

---

## 📍 ROUTE REFERENCE

### Authentication Routes

| Route       | Method | Description          |
| ----------- | ------ | -------------------- |
| `/login`    | GET    | Login form           |
| `/login`    | POST   | Process login        |
| `/register` | GET    | Register form        |
| `/register` | POST   | Process registration |
| `/logout`   | GET    | Logout user          |
| `/home`     | GET    | Home redirect        |

### Admin Routes

| Route                      | Method | Description                     |
| -------------------------- | ------ | ------------------------------- |
| `/admin/dashboard`         | GET    | Admin dashboard                 |
| `/admin/users`             | GET    | List users (paginated)          |
| `/admin/users/{id}`        | GET    | Edit user form                  |
| `/admin/users/{id}`        | POST   | Update user                     |
| `/admin/users/{id}/delete` | GET    | Delete user                     |
| `/admin/cars`              | GET    | List cars (paginated, filtered) |
| `/admin/cars/create`       | GET    | Create car form                 |
| `/admin/cars/create`       | POST   | Store new car                   |
| `/admin/cars/{id}`         | GET    | Edit car form                   |
| `/admin/cars/{id}`         | POST   | Update car                      |
| `/admin/cars/{id}/delete`  | GET    | Delete car                      |

### User Routes

| Route               | Method | Description                 |
| ------------------- | ------ | --------------------------- |
| `/user/dashboard`   | GET    | User dashboard              |
| `/user/browse-cars` | GET    | Browse cars (search/filter) |
| `/user/cars/{id}`   | GET    | Car details                 |
| `/user/profile`     | GET    | User profile                |

---

## 🗄️ DATABASE QUICK REFERENCE

### Users Table Schema

```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Cars Table Schema

```sql
CREATE TABLE cars (
    id INT PRIMARY KEY AUTO_INCREMENT,
    brand VARCHAR(100) NOT NULL,
    model VARCHAR(100) NOT NULL,
    year INT NOT NULL,
    type ENUM('SUV', 'Sedan', 'MPV', 'Hatchback'),
    price_per_day DECIMAL(10,2) NOT NULL,
    seats INT NOT NULL,
    transmission VARCHAR(50),
    fuel VARCHAR(50),
    status ENUM('available', 'rented', 'maintenance') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_type (type),
    INDEX idx_brand (brand),
    INDEX idx_year (year)
);
```

### Useful Queries

```sql
-- Get all users
SELECT id, name, email, role FROM users;

-- Get admin users only
SELECT * FROM users WHERE role = 'admin';

-- Get available cars
SELECT * FROM cars WHERE status = 'available';

-- Count cars by type
SELECT type, COUNT(*) as count FROM cars GROUP BY type;

-- Find user by email
SELECT * FROM users WHERE email = 'admin@sewacar.com';

-- Update user role
UPDATE users SET role = 'admin' WHERE id = 1;

-- Delete user
DELETE FROM users WHERE id = 5;

-- Hash password
UPDATE users SET password = '$2y$10$HASH_HERE' WHERE id = 1;
```

---

## 🎮 MODEL METHODS QUICK REFERENCE

### User Model (`app/models/User.php`)

```php
// Create
register($name, $email, $password, $role)
create($data) // Not used, use register()

// Read
getById($id)
getAll($page, $perPage, $search, $role)
login($email, $password)

// Count
countAll($search, $role)

// Update
update($id, $data)

// Delete
delete($id)

// Utility
emailExists($email, $excludeId)
```

### Car Model (`app/models/Car.php`)

```php
// Create
create($data)

// Read
read($id) // Get single car
getAll($page, $perPage, $filters)

// Search
search($keyword, $page, $perPage)

// Count
countAll($filters)
countSearch($keyword)

// Update
update($id, $data)

// Delete
delete($id)

// Utility
getAvailable()
```

---

## 🎯 CONTROLLER METHODS QUICK REFERENCE

### AuthController

```php
register()      // GET/POST registration
login()         // GET/POST login
logout()        // GET logout
```

### HomeController

```php
index()         // Redirect to appropriate dashboard
```

### AdminController

```php
// Users
users()         // List users with pagination & filter
userDetail($id) // Show/edit user form
editUser($id)   // Process user update
deleteUser($id) // Delete user

// Cars
cars()          // List cars with filters
createCar()     // GET/POST create car
editCar($id)    // GET/POST edit car
deleteCar($id)  // Delete car
```

### UserController

```php
dashboard()     // User dashboard
browseCars()    // Browse with search/filter
carDetail($id)  // Car details
profile()       // User profile
```

---

## 🔧 HELPER FUNCTIONS QUICK REFERENCE

### String Functions

```php
sanitize($string)           // Remove XSS
truncate($string, $length)  // Truncate text
formatCurrency($amount)     // Format as currency
formatDate($date)           // Format date
```

### Validation Functions

```php
isValidEmail($email)        // Validate email
isStrongPassword($pass)     // Check password strength
isValidPhone($phone)        // Validate phone
```

### HTTP Functions

```php
getMethod()                 // GET or POST
isPost()                    // Check if POST
isGet()                     // Check if GET
getQuery($key, $default)    // Get GET parameter
getPost($key, $default)     // Get POST parameter
redirect($url)              // Redirect to URL
```

### Session Functions

```php
setSession($key, $value)    // Set session
getSession($key, $default)  // Get session
hasSession($key)            // Check if exists
deleteSession($key)         // Delete session
flashMessage($msg, $type)   // Display one-time message
```

### File Functions

```php
fileExists($path)           // Check if file exists
getFileExtension($file)     // Get file extension
isImage($filename)          // Check if image
```

### Pagination & Debug

```php
calculatePagination($total, $perPage)  // Calc pagination
dd($var, $die=true)         // Debug & dump
logMessage($msg, $type)     // Log message
```

---

## 🔐 SECURITY QUICK REFERENCE

### Password Hashing

```php
// Hash password
$hashed = password_hash('password123', PASSWORD_BCRYPT);

// Verify password
if (password_verify('password123', $hashed)) {
    // Correct password
}

// Update password in DB
UPDATE users SET password = '$2y$10$...' WHERE id = 1;
```

### SQL Injection Prevention

```php
// ❌ DON'T
$query = "SELECT * FROM users WHERE id = $id";

// ✅ DO
$query = "SELECT * FROM users WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->execute([':id' => $id]);
```

### XSS Prevention

```php
// ❌ DON'T
echo $userInput;

// ✅ DO
echo htmlspecialchars($userInput);
```

### Middleware Protection

```php
// Check authentication
AuthMiddleware::checkAuth()

// Check admin role
AuthMiddleware::checkAdmin()

// Allow guests only
AuthMiddleware::checkGuest()
```

---

## 📊 PAGINATION QUICK REFERENCE

### In Controller

```php
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 10;

$items = $model->getAll($page, $perPage);
$total = $model->countAll();
$totalPages = ceil($total / $perPage);

$data = [
    'items' => $items,
    'currentPage' => $page,
    'totalPages' => $totalPages,
    'total' => $total
];
```

### In View

```php
<?php for ($i = 1; $i <= $data['totalPages']; $i++): ?>
    <a href="?page=<?= $i ?>"
       class="<?= $i === $data['currentPage'] ? 'active' : '' ?>">
        <?= $i ?>
    </a>
<?php endfor; ?>
```

---

## 🎨 FILTERING QUICK REFERENCE

### User Filter (Admin)

```php
// In controller
$filters = [
    'search' => $_GET['search'] ?? '',
    'role' => $_GET['role'] ?? ''
];
$users = $model->getAll($page, 10, $filters['search'], $filters['role']);
```

### Car Filter (Admin)

```php
$filters = [
    'brand' => $_GET['brand'] ?? '',
    'type' => $_GET['type'] ?? '',
    'status' => $_GET['status'] ?? '',
    'minPrice' => $_GET['minPrice'] ?? '',
    'maxPrice' => $_GET['maxPrice'] ?? '',
    'year' => $_GET['year'] ?? ''
];
$cars = $model->getAll($page, 10, $filters);
```

### Car Search (User)

```php
$keyword = $_GET['search'] ?? '';
if ($keyword) {
    $cars = $model->search($keyword, $page, 10);
} else {
    $cars = $model->getAll($page, 10, $filters);
}
```

---

## 🔍 DEBUGGING QUICK REFERENCE

### Quick Debug

```php
// Dump & die
dd($variable);

// Dump only
dd($variable, false);

// Log message
logMessage('Debug info', 'debug');

// Check session
dd($_SESSION);

// Check GET/POST
dd($_GET);
dd($_POST);
```

### View Source

```php
// In controller
var_dump($data);
echo "<!-- Debug: ";
var_dump($items);
echo " -->";

// In view
<?php var_dump($data); ?>
```

### Check Logs

```bash
tail -f storage/logs/log.txt
```

---

## 📝 CODE SNIPPET TEMPLATES

### New Model Method

```php
public function methodName($param1, $param2) {
    $query = "SELECT * FROM {$this->table} WHERE condition = :param";
    $stmt = $this->db->prepare($query);
    $stmt->execute([':param' => $param1]);
    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
}
```

### New Controller Method

```php
public function methodName() {
    AuthMiddleware::checkAdmin();

    $data = $this->model->getAll();

    return view('path/to/view', $data);
}
```

### New Route

```php
$router->get('path/to/route', 'ControllerName', 'methodName');
$router->post('path/to/route', 'ControllerName', 'methodName');
$router->get('path/to/route/{id}', 'ControllerName', 'methodName');
```

### New Helper Function

```php
function helperName($param) {
    // Process
    return $result;
}
```

---

## 🎯 COMMON COMMANDS

### Database

```bash
# Import database
mysql -u root -p sewacar_app < database/sewacar_app.sql

# Access MySQL
mysql -u root -p

# Show databases
SHOW DATABASES;

# Use database
USE sewacar_app;

# Show tables
SHOW TABLES;

# Describe table
DESCRIBE users;
```

### PHP

```bash
# Check syntax
php -l public/index.php

# Run script
php script.php

# Interactive shell
php -a

# Get info
php -i | grep -E "(PHP Version|Loaded .ini)"
```

### Apache

```bash
# Check mod_rewrite
a2enmod rewrite

# Restart Apache
sudo service apache2 restart

# Check syntax
apache2ctl configtest

# View error log
tail -f /var/log/apache2/error.log

# View access log
tail -f /var/log/apache2/access.log
```

---

## 🆘 EMERGENCY FIX

### Site Down - What to Do

1. Check Apache running: `sudo service apache2 status`
2. Check MySQL running: `sudo service mysql status`
3. Check PHP errors: `tail -f /var/log/apache2/error.log`
4. Check logs: `tail -f storage/logs/log.txt`
5. Enable debug: Edit `public/index.php`
6. Check database: `mysql -u root -p`

### Quick Restart

```bash
# Restart everything
sudo service apache2 restart
sudo service mysql restart

# Clear cache
rm storage/logs/*
rm storage/sessions/*
```

### Last Resort

```bash
# Restore from backup
cp database/backup.sql database/sewacar_app.sql
mysql -u root -p sewacar_app < database/sewacar_app.sql

# Reset to default
git checkout .
git pull
```

---

**Last Updated:** 2026-01-06  
**Version:** 1.0  
**Quick Ref Sheet:** Yes

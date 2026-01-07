# Developer's Checklist & Guide

## ✅ PRE-DEVELOPMENT CHECKLIST

### Environment Setup

- [ ] PHP 7.4+ installed & verified
- [ ] MySQL/MariaDB installed & running
- [ ] Apache installed with mod_rewrite enabled
- [ ] Text editor/IDE ready (VSCode, PHPStorm, etc)
- [ ] Git installed (optional but recommended)

### Database Setup

- [ ] Database `sewacar_app` created
- [ ] `database/sewacar_app.sql` imported
- [ ] Tables `users` and `cars` verified
- [ ] Demo data exists (2 users, 10 cars)

### Application Configuration

- [ ] `app/config/Database.php` configured
- [ ] `.htaccess` files in place (root & public)
- [ ] `storage/logs` folder writable (chmod 755)
- [ ] `storage/sessions` folder writable (chmod 755)

### Testing Initial Setup

- [ ] Can access login page
- [ ] Can login as admin
- [ ] Can login as user
- [ ] Dashboard loads correctly
- [ ] No 404 errors

---

## 📚 PROJECT STRUCTURE GUIDE

### When to Edit Files

#### `app/config/Database.php`

- Only file you MUST edit for setup
- Change: `$host`, `$db`, `$user`, `$password`
- Purpose: Database connection configuration

#### `public/index.php`

- Edit ONLY to add new routes
- Do NOT modify autoloader section
- Example: Add `$router->get('new/path', 'Controller', 'method');`

#### `app/helpers.php`

- Add new utility functions here
- Keep functions generic & reusable
- Document with comments

#### Controllers (`app/controllers/`)

- One controller per major feature
- Naming: PascalCaseController.php
- Example: `ProductController.php`, `OrderController.php`
- Do NOT put database logic here, use Models

#### Models (`app/models/`)

- One model per database table
- All database operations go here
- Naming: PascalCase.php matching table name
- Example: `Product.php` for products table
- Always use prepared statements

#### Views (`app/views/`)

- Pure HTML + PHP template
- Avoid business logic here
- Receive data via `$data` variable
- Example: `$data['users']`, `$data['totalPages']`

#### Middlewares (`app/middlewares/`)

- Authentication & authorization only
- Static methods for reusability
- Check in controller \_\_construct()
- Example: `AuthMiddleware::checkAdmin()`

---

## 🚀 ADDING NEW FEATURES

### Example: Add Product CRUD

#### Step 1: Create Model

File: `app/models/Product.php`

```php
namespace App\Models;

use App\Config\Database;

class Product {
    private $db;
    private $table = 'products';

    public function __construct() {
        $database = new Database();
        $this->db = $database->getPDO();
    }

    public function create($data) {
        // INSERT logic
    }

    public function getAll($page, $perPage, $filters = []) {
        // SELECT with pagination
    }

    // ... more methods
}
```

#### Step 2: Create Controller

File: `app/controllers/ProductController.php`

```php
namespace App\Controllers;

use App\Models\Product;
use App\Middlewares\AuthMiddleware;

class ProductController {
    private $model;

    public function __construct() {
        AuthMiddleware::checkAdmin();
        $this->model = new Product();
    }

    public function list() {
        $products = $this->model->getAll(1, 10);
        // ... return view
    }
}
```

#### Step 3: Create Views

Files:

- `app/views/admin/products.php` - List view
- `app/views/admin/product-detail.php` - Detail/Edit view

#### Step 4: Add Routes

File: `public/index.php`

```php
$router->get('admin/products', 'ProductController', 'list');
$router->get('admin/products/{id}', 'ProductController', 'detail');
$router->post('admin/products', 'ProductController', 'create');
```

#### Step 5: Create Database Table

```sql
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

---

## 🔍 CODE PATTERNS TO FOLLOW

### Database Queries - ALWAYS Use Prepared Statements

✅ CORRECT:

```php
$query = "SELECT * FROM users WHERE email = :email";
$stmt = $this->db->prepare($query);
$stmt->execute([':email' => $email]);
```

❌ WRONG:

```php
$query = "SELECT * FROM users WHERE email = '$email'";
$result = $this->db->query($query);
```

### Pagination Pattern

```php
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 10;
$offset = ($page - 1) * $perPage;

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

### Filtering Pattern

```php
$filters = [
    'search' => isset($_GET['search']) ? trim($_GET['search']) : '',
    'status' => isset($_GET['status']) ? trim($_GET['status']) : '',
    'type' => isset($_GET['type']) ? trim($_GET['type']) : ''
];

$items = $model->getAll(1, 10, $filters);
```

### Validation Pattern

```php
$errors = [];

if (empty($name)) {
    $errors[] = "Name is required";
}

if (!isValidEmail($email)) {
    $errors[] = "Invalid email format";
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header('Location: /form');
    exit();
}

// Process data
```

### Authentication Pattern

```php
class YourController {
    public function __construct() {
        AuthMiddleware::checkAuth();  // Require login
        // or
        AuthMiddleware::checkAdmin(); // Require admin role
    }
}
```

---

## 🐛 DEBUGGING TIPS

### Enable Error Display

Add to `public/index.php` (dev only):

```php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
```

### Debug Variables

Use helper function:

```php
dd($variable);  // Dump & die (for debugging)
dd($variable, false); // Dump only (don't die)
```

### Log Messages

```php
logMessage('User login failed', 'error');
logMessage('Database operation completed', 'info');
// Check logs in storage/logs/
```

### Check Session

```php
// View all session data
dd($_SESSION);

// Check specific key
dd($_SESSION['user_id'] ?? 'Not set');
```

### Database Query Debugging

```php
// Log the query before executing
$query = "SELECT * FROM users WHERE id = :id";
logMessage("Query: $query with ID: $id", 'debug');

$stmt = $this->db->prepare($query);
$result = $stmt->execute([':id' => $id]);

if (!$result) {
    logMessage("Query failed: " . implode(", ", $stmt->errorInfo()), 'error');
}
```

---

## 📋 CODE REVIEW CHECKLIST

Before committing code, verify:

### General

- [ ] No syntax errors (PHP -l)
- [ ] Follows naming conventions (camelCase/PascalCase)
- [ ] Has comments for complex logic
- [ ] No hardcoded values (use config or parameters)
- [ ] DRY principle followed (no code duplication)

### Database

- [ ] All queries use prepared statements
- [ ] Handles database errors gracefully
- [ ] Indexes added for frequently queried columns
- [ ] Data validated before insert/update

### Security

- [ ] User inputs sanitized
- [ ] SQL injection prevented (prepared statements)
- [ ] XSS prevented (htmlspecialchars in views)
- [ ] CSRF prevention (if needed)
- [ ] Passwords hashed with BCRYPT
- [ ] No sensitive data in logs

### Performance

- [ ] No N+1 queries
- [ ] Uses pagination for large datasets
- [ ] Efficient database queries
- [ ] Lazy loading where applicable

### Code Quality

- [ ] Functions have single responsibility
- [ ] Max function length: ~50 lines
- [ ] Clear variable names
- [ ] Proper error handling
- [ ] Consistent indentation & formatting

---

## 🎯 COMMON DEVELOPMENT TASKS

### Task 1: Add New Column to Existing Table

```sql
ALTER TABLE cars ADD COLUMN color VARCHAR(50) AFTER fuel;
```

Then update:

- Model: Add to create/update methods
- Controller: Handle new field
- View: Add input field

### Task 2: Add New Status to Enum

```sql
ALTER TABLE cars MODIFY COLUMN status ENUM('available', 'rented', 'maintenance', 'sold');
```

Then update:

- Model: Update filter logic if needed
- View: Update dropdown options

### Task 3: Add Validation

```php
// In controller
if (strlen($password) < 6) {
    $_SESSION['error'] = "Password min 6 characters";
    header('Location: /form');
    exit();
}
```

### Task 4: Add Custom Helper Function

```php
// In app/helpers.php
function yourFunction($param) {
    return $result;
}

// Use anywhere
yourFunction($param);
```

### Task 5: Add New Model Method

```php
// In app/models/YourModel.php
public function findByStatus($status) {
    $query = "SELECT * FROM {$this->table} WHERE status = :status";
    $stmt = $this->db->prepare($query);
    $stmt->execute([':status' => $status]);
    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
}
```

---

## 📊 PERFORMANCE OPTIMIZATION

### Database

- [ ] Add indexes on frequently searched columns
- [ ] Use LIMIT for large queries
- [ ] Avoid SELECT \*
- [ ] Use JOIN instead of multiple queries
- [ ] Monitor slow query log

### PHP

- [ ] Use prepared statements (already done)
- [ ] Cache static data
- [ ] Minimize autoloader includes
- [ ] Use early returns in functions
- [ ] Lazy load when possible

### Frontend

- [ ] Minify CSS & JS
- [ ] Compress images
- [ ] Use browser caching
- [ ] Lazy load images
- [ ] Implement pagination

---

## 🚨 COMMON MISTAKES TO AVOID

1. ❌ **Don't mix business logic in views**

   - ✅ Do it in controllers/models

2. ❌ **Don't use string concatenation in SQL**

   - ✅ Use prepared statements

3. ❌ **Don't store passwords in plain text**

   - ✅ Use password_hash() with BCRYPT

4. ❌ **Don't output user input directly**

   - ✅ Use htmlspecialchars()

5. ❌ **Don't handle errors silently**

   - ✅ Log & display user-friendly messages

6. ❌ **Don't query database in loop**

   - ✅ Use JOIN or load all at once

7. ❌ **Don't use global variables**

   - ✅ Pass as parameters

8. ❌ **Don't commit secrets to repository**
   - ✅ Use .env or config files (git ignored)

---

## 🔧 TROUBLESHOOTING

| Problem             | Solution                                                |
| ------------------- | ------------------------------------------------------- |
| 404 errors          | Check .htaccess, enable mod_rewrite, verify routes      |
| Database error      | Check Database.php config, verify MySQL running         |
| Session not working | Check storage/sessions writable, verify session_start() |
| Password incorrect  | Verify bcrypt hash in database                          |
| Permission denied   | Check folder permissions (chmod 755)                    |
| Memory limit        | Increase in php.ini or use pagination                   |
| Slow queries        | Add indexes, optimize SQL, check logs                   |
| File not found      | Check file path case-sensitivity (Linux)                |

---

## 📞 GETTING HELP

### Resources

- PHP Manual: https://www.php.net/manual/
- PDO Guide: https://www.php.net/manual/en/book.pdo.php
- MySQL Docs: https://dev.mysql.com/doc/
- Stack Overflow: Tag: php, mysql, apache

### In This Project

- DOCUMENTATION.md - Complete reference
- API.md - Endpoint documentation
- Code comments - Inline documentation
- Helper functions - Common tasks

---

## ✅ LAUNCH CHECKLIST

Before going to production:

### Security

- [ ] HTTPS/SSL enabled
- [ ] Database password strong
- [ ] Hide error details from users
- [ ] Enable firewalls
- [ ] Regular backups configured
- [ ] Disable file uploads or validate strictly

### Performance

- [ ] Database indexes added
- [ ] Pagination implemented
- [ ] Caching enabled
- [ ] Query optimization done
- [ ] CDN for static assets (optional)

### Monitoring

- [ ] Error logging enabled
- [ ] Performance monitoring setup
- [ ] Backup & recovery plan
- [ ] Uptime monitoring
- [ ] Database backup automated

### Configuration

- [ ] Database credentials secured
- [ ] Error display disabled
- [ ] PHP error reporting configured
- [ ] Session timeout appropriate
- [ ] CORS properly configured (if needed)

---

**Last Updated:** 2026-01-06  
**Version:** 1.0.0  
**For:** PHP OOP Development Team

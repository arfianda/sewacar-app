# Troubleshooting & FAQ

## ❓ FREQUENTLY ASKED QUESTIONS

### Q1: Bagaimana cara mulai menggunakan aplikasi?

**A:** Ikuti langkah ini:

1. Import database:

   ```bash
   mysql -u root -p sewacar_app < database/sewacar_app.sql
   ```

2. Edit `app/config/Database.php` dengan credentials MySQL Anda:

   ```php
   private $host = 'localhost';
   private $db = 'sewacar_app';
   private $user = 'root';
   private $password = 'your_password';
   ```

3. Pastikan Apache mod_rewrite enabled

4. Akses: `http://localhost/sewacar/login`

5. Login dengan:
   - Admin: `admin@sewacar.com` / `password123`
   - User: `user@sewacar.com` / `password123`

---

### Q2: Apa saja fitur yang tersedia?

**A:** Fitur lengkap aplikasi:

**Untuk Admin:**

- ✅ Dashboard dengan statistik
- ✅ Kelola users (CRUD + filter + pagination)
- ✅ Kelola mobil (CRUD + filter advanced + pagination)
- ✅ Edit/delete users dan mobil
- ✅ Lihat detail setiap data

**Untuk User:**

- ✅ Dashboard dengan mobil tersedia
- ✅ Browse mobil dengan filter (tipe, harga, tahun)
- ✅ Search mobil berdasarkan keyword
- ✅ Lihat detail mobil
- ✅ Lihat profil user
- ✅ Pagination di semua list

---

### Q3: Bagaimana struktur database?

**A:** Aplikasi menggunakan 2 tabel:

**Tabel: users**

- id (Primary Key)
- name (VARCHAR 255)
- email (VARCHAR 255, UNIQUE)
- password (VARCHAR 255, BCRYPT hashed)
- role (ENUM: admin, user)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)

**Tabel: cars**

- id (Primary Key)
- brand (VARCHAR 100)
- model (VARCHAR 100)
- year (INT)
- type (ENUM: SUV, Sedan, MPV, Hatchback)
- price_per_day (DECIMAL 10,2)
- seats (INT)
- transmission (VARCHAR 50)
- fuel (VARCHAR 50)
- status (ENUM: available, rented, maintenance)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)

**Indexes:**

- email (users)
- status, type, brand, year (cars)

---

### Q4: Bagaimana cara menambah user baru?

**A:** Ada 2 cara:

**Cara 1: Register (Untuk user regular)**

1. Akses `/register`
2. Isi form: nama, email, password
3. Klik Register
4. Secara otomatis mendapat role 'user'

**Cara 2: Admin buat langsung via SQL**

```sql
INSERT INTO users (name, email, password, role)
VALUES (
    'John Admin',
    'john@sewacar.com',
    '$2y$10$YOUR_BCRYPT_HASH',
    'admin'
);
```

Untuk hash password, gunakan:

```php
echo password_hash('password123', PASSWORD_BCRYPT);
```

---

### Q5: Bagaimana cara menambah mobil baru?

**A:** Hanya admin yang bisa:

1. Login sebagai admin
2. Klik Admin Panel → Cars
3. Klik "Add New Car"
4. Isi form (semua field required):
   - Brand
   - Model
   - Year
   - Type
   - Price per day
   - Seats
   - Transmission
   - Fuel
   - Status
5. Klik "Add Car"

Atau via SQL:

```sql
INSERT INTO cars (
    brand, model, year, type, price_per_day,
    seats, transmission, fuel, status
) VALUES (
    'Toyota', 'Avanza', 2023, 'MPV', 350000,
    7, 'Manual', 'Gasoline', 'available'
);
```

---

### Q6: Bagaimana cara menggunakan filter?

**A:** Ada beberapa filter:

**Admin Panel - Users Filter:**

- Search: Cari berdasarkan nama atau email
- Role: Filter by role (admin/user)

**Admin Panel - Cars Filter:**

- Brand: Text search
- Type: Dropdown (SUV, Sedan, MPV, Hatchback)
- Status: Dropdown (available, rented, maintenance)
- Price Range: Min dan Max price
- Year: Tahun mobil

Contoh URL dengan filter:

```
/admin/cars?brand=Toyota&type=SUV&status=available&minPrice=300000&maxPrice=500000&year=2023&page=1
```

**User Dashboard - Cars Filter:**

- Search keyword: Cari di brand, model, type
- Type: Filter by tipe
- Price Range: Min - Max price

---

### Q7: Bagaimana pagination bekerja?

**A:** Pagination otomatis di semua halaman list:

- **Items per page:** 10 item
- **Pagination links:** First | Previous | Numbers | Next | Last
- **Filter preserved:** Saat pindah halaman, filter tetap
- **Query string:** `?page=2&search=toyota`

Contoh navigasi:

```
Page 1: /admin/users?page=1
Page 2: /admin/users?page=2&search=john
Page 3: /admin/cars?page=3&brand=Toyota&type=SUV
```

---

### Q8: Bagaimana keamanan aplikasi?

**A:** Beberapa layer keamanan:

1. **Password Hashing**

   - Menggunakan BCRYPT
   - Salt otomatis
   - Cost factor: 10

2. **SQL Injection Prevention**

   - Prepared statements
   - Parameter binding

3. **XSS Prevention**

   - htmlspecialchars() di views
   - Input sanitization

4. **Authentication**

   - Session-based
   - Role-based access control
   - Middleware checks

5. **Authorization**
   - Admin only untuk management
   - User hanya browse
   - checkAdmin() middleware

---

### Q9: Bagaimana struktur folder aplikasi?

**A:**

```
sewacar/
├── app/
│   ├── config/
│   │   ├── Router.php (Routing logic)
│   │   ├── Database.php (Database connection)
│   │   └── Autoloader.php (PSR-4 autoloader)
│   ├── controllers/
│   │   ├── HomeController.php
│   │   ├── AuthController.php
│   │   ├── AdminController.php
│   │   └── UserController.php
│   ├── models/
│   │   ├── User.php (User CRUD)
│   │   └── Car.php (Car CRUD)
│   ├── middlewares/
│   │   └── AuthMiddleware.php (Auth checks)
│   ├── views/
│   │   ├── login.php
│   │   ├── register.php
│   │   ├── admin/ (12 views)
│   │   └── user/ (4 views)
│   └── helpers.php (25+ utility functions)
├── public/
│   ├── index.php (Entry point)
│   ├── .htaccess (URL rewriting)
│   ├── css/ (Existing assets)
│   ├── images/
│   └── js/
├── storage/
│   ├── logs/
│   └── sessions/
├── database/
│   └── sewacar_app.sql
├── .htaccess (Root routing)
└── [Documentation files]
```

---

### Q10: Bagaimana cara menambah fitur baru?

**A:** Ikuti MVC pattern:

1. **Buat Model** (`app/models/Feature.php`)
2. **Buat Controller** (`app/controllers/FeatureController.php`)
3. **Buat Views** (`app/views/feature*.php`)
4. **Add Routes** (edit `public/index.php`)
5. **Create Database Table** (jika perlu)
6. **Test** semua functionality

Contoh lengkap ada di DEVELOPER_GUIDE.md

---

## 🐛 TROUBLESHOOTING

### Problem 1: "404 Not Found" Error

**Symptoms:** Semua halaman menunjukkan 404 error

**Possible Causes:**

1. mod_rewrite tidak enabled
2. .htaccess configuration salah
3. RewriteBase path salah

**Solutions:**

```bash
# Cek mod_rewrite enabled
a2enmod rewrite

# Restart Apache
sudo service apache2 restart

# Check .htaccess
# Root .htaccess:
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>

# public/.htaccess:
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /sewacar/
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.+)$ index.php?url=$1 [QSA,L]
</IfModule>
```

---

### Problem 2: Database Connection Error

**Symptoms:** "SQLSTATE[HY000]: General error" atau "Connection failed"

**Possible Causes:**

1. MySQL/MariaDB tidak running
2. Database credentials salah
3. Database tidak exist

**Solutions:**

```bash
# Check MySQL running
sudo service mysql status

# Start MySQL jika belum
sudo service mysql start

# Login ke MySQL
mysql -u root -p

# Verify database exists
SHOW DATABASES;

# Edit Database.php credentials
// app/config/Database.php
private $host = 'localhost';
private $db = 'sewacar_app';
private $user = 'root';
private $password = 'your_password';

# Test connection
php -r "require 'app/config/Database.php'; new Database();"
```

---

### Problem 3: Login Failed

**Symptoms:** "Invalid email or password" meski credential benar

**Possible Causes:**

1. Password tidak di-hash dengan BCRYPT
2. Email tidak sesuai (case sensitive)
3. User tidak exist

**Solutions:**

```php
// Hash password dengan BCRYPT
$hashed = password_hash('password123', PASSWORD_BCRYPT);
echo $hashed;

// Copy hash ke SQL
UPDATE users SET password = '$2y$10$...' WHERE email = 'user@sewacar.com';

// Verify password
password_verify('password123', '$2y$10$...');
```

---

### Problem 4: Session Not Working

**Symptoms:** Login gagal, session tidak tersimpan

**Possible Causes:**

1. session_start() tidak dipanggil
2. storage/sessions folder tidak writable
3. Session handler error

**Solutions:**

```bash
# Check folder writable
chmod 755 storage/sessions
chmod 755 storage/logs

# Verify session_start() di index.php
// public/index.php - line awal
session_start();

# Check session dir di php.ini
php -r "echo ini_get('session.save_path');"

# Test session manual
php -r "session_start(); $_SESSION['test'] = 'ok'; echo 'Session OK';"
```

---

### Problem 5: Pagination Not Working

**Symptoms:** Pagination links tidak berfungsi atau filter hilang

**Possible Causes:**

1. Query string tidak preserved
2. $\_GET parameter tidak terlewat
3. Pagination logic error

**Solutions:**

```php
// Pastikan query string preserved di view:
<a href="?page=2&search=<?= urlencode($_GET['search'] ?? '') ?>&role=<?= $_GET['role'] ?? '' ?>">
    Next
</a>

// Verify $_GET di controller:
dd($_GET); // Lihat semua parameter

// Check pagination calculation:
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 10;
$offset = ($page - 1) * $perPage;
```

---

### Problem 6: Styles/JavaScript Not Loading

**Symptoms:** Halaman terlihat jelek, JavaScript tidak berfungsi

**Possible Causes:**

1. Asset path salah
2. Relative path issue
3. CSS/JS file tidak exist

**Solutions:**

```html
<!-- Gunakan absolute path dari public/ -->
<link rel="stylesheet" href="/sewacar/css/style.css" />
<script src="/sewacar/js/script.js"></script>

<!-- Atau relative path dari view -->
<link rel="stylesheet" href="../../css/style.css" />
<script src="../../js/script.js"></script>

<!-- Verify file exist -->
ls -la public/css/style.css ls -la public/js/script.js
```

---

### Problem 7: CRUD Operations Failing

**Symptoms:** Create/Update/Delete tidak bekerja

**Possible Causes:**

1. Validation error
2. Database permission issue
3. SQL syntax error

**Solutions:**

```php
// Enable error display (dev only)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Log error di controller
try {
    $result = $model->create($data);
} catch (Exception $e) {
    logMessage("Error: " . $e->getMessage(), 'error');
    dd($e);
}

// Check database permissions
GRANT ALL PRIVILEGES ON sewacar_app.* TO 'root'@'localhost';

// Verify prepared statement
$query = "INSERT INTO cars (...) VALUES (...)"
dd($query); // Lihat SQL query
```

---

### Problem 8: Performance Issues

**Symptoms:** Halaman loading lambat, timeout

**Possible Causes:**

1. N+1 query problem
2. Large dataset tanpa pagination
3. Unoptimized database query

**Solutions:**

```php
// Add pagination (sudah done)
$page = 1;
$perPage = 10;
$model->getAll($page, $perPage);

// Optimize query
// JANGAN: SELECT *
// LAKUKAN: SELECT id, name, email

// Add indexes
ALTER TABLE cars ADD INDEX idx_status (status);
ALTER TABLE users ADD INDEX idx_email (email);

// Check query performance
EXPLAIN SELECT * FROM cars WHERE status = 'available';
```

---

### Problem 9: Folder Permission Denied

**Symptoms:** "Permission denied" saat write file

**Possible Causes:**

1. Folder permission 644 (read only)
2. Apache user tidak punya access
3. Ownership wrong

**Solutions:**

```bash
# Set proper permissions
chmod 755 storage/
chmod 755 storage/logs
chmod 755 storage/sessions
chmod 755 app/views

# Set ownership (Linux)
sudo chown -R www-data:www-data /var/www/sewacar
sudo chmod -R 755 /var/www/sewacar

# Verify
ls -la storage/logs
```

---

### Problem 10: Admin Access Denied

**Symptoms:** Login sebagai admin tapi access denied ke admin panel

**Possible Causes:**

1. User role bukan 'admin'
2. Session corruption
3. Middleware check fail

**Solutions:**

```php
// Check user role di database
SELECT id, email, role FROM users WHERE email = 'admin@sewacar.com';

// Update role jika salah
UPDATE users SET role = 'admin' WHERE email = 'admin@sewacar.com';

// Clear session dan re-login
// Atau manual logout:
session_destroy();

// Verify middleware
// app/middlewares/AuthMiddleware.php - checkAdmin()
if ($_SESSION['role'] !== 'admin') {
    redirect('/login');
}
```

---

## 📊 PERFORMANCE TUNING

### Database Optimization

```sql
-- Add missing indexes
ALTER TABLE users ADD INDEX idx_email (email);
ALTER TABLE cars ADD INDEX idx_status (status);
ALTER TABLE cars ADD INDEX idx_type (type);
ALTER TABLE cars ADD INDEX idx_brand (brand);

-- Verify indexes
SHOW INDEXES FROM cars;
SHOW INDEXES FROM users;

-- Optimize tables
OPTIMIZE TABLE cars;
OPTIMIZE TABLE users;

-- Check slow queries
SET GLOBAL slow_query_log = 'ON';
SET GLOBAL long_query_time = 1;
```

### PHP Optimization

```php
// Enable opcache (production)
opcache.enable=1
opcache.memory_consumption=128

// Set proper error reporting
error_reporting(E_ALL);
display_errors=0 (production)
display_errors=1 (development)

// Increase PHP limits
max_execution_time=30
memory_limit=128M
upload_max_filesize=50M
```

### Apache Optimization

```apache
# Enable compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/css text/javascript
</IfModule>

# Browser caching
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
</IfModule>
```

---

## 🆘 GETTING HELP

### When Something Goes Wrong

1. **Check logs first**

   ```bash
   tail -f storage/logs/log.txt
   ```

2. **Enable debug mode**

   ```php
   // In public/index.php
   ini_set('display_errors', 1);
   error_reporting(E_ALL);
   ```

3. **Use dd() helper**

   ```php
   dd($variable);
   dd($_SESSION);
   dd($_GET);
   ```

4. **Read documentation**

   - QUICKSTART.md - Quick reference
   - DOCUMENTATION.md - Complete guide
   - API.md - Endpoint documentation
   - DEVELOPER_GUIDE.md - Development patterns

5. **Search Stack Overflow**

   - Tag: php, mysql, apache
   - Your error message

6. **Check Apache logs**
   ```bash
   tail -f /var/log/apache2/error.log
   tail -f /var/log/apache2/access.log
   ```

---

**Last Updated:** 2026-01-06  
**Troubleshooting Version:** 1.0  
**Common Issues Covered:** 10+

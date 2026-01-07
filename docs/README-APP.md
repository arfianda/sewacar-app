# Modular Routing App - Sewacar

# STRUKTUR FOLDER

sewacar/
├── app/
│ ├── config/
│ │ ├── Autoloader.php - PSR-4 Autoloader
│ │ ├── Database.php - Koneksi PDO Database
│ │ └── Router.php - Modular Router
│ ├── controllers/
│ │ ├── HomeController.php - Controller Home/Index
│ │ ├── AuthController.php - Login & Register
│ │ ├── AdminController.php - Admin Panel (CRUD Users & Cars)
│ │ └── UserController.php - User Dashboard & Browse
│ ├── models/
│ │ ├── User.php - User Model (CRUD, Search, Pagination)
│ │ └── Car.php - Car Model (CRUD, Filter, Search, Pagination)
│ ├── middlewares/
│ │ └── AuthMiddleware.php - Authentication & Authorization
│ └── views/
│ ├── login.php
│ ├── register.php
│ ├── admin/
│ │ ├── dashboard.php - Admin Dashboard
│ │ ├── users.php - User Management List (Pagination + Filter)
│ │ ├── user-detail.php - Edit User
│ │ ├── cars.php - Car Management List (Pagination + Filter)
│ │ ├── create-car.php - Create Car
│ │ └── car-detail.php - Edit Car
│ └── user/
│ ├── dashboard.php - User Dashboard
│ ├── browse-cars.php - Browse Cars (Search + Filter + Pagination)
│ ├── car-detail.php - Car Detail
│ └── profile.php - User Profile
├── public/
│ ├── .htaccess - URL Rewriting
│ └── index.php - Entry Point
├── storage/
│ ├── logs/ - Folder untuk logs
│ └── sessions/ - Folder untuk sessions
├── database/
│ └── sewacar_app.sql - Database Schema & Demo Data
├── .htaccess - Root htaccess
├── README.md
└── [assets from original project]

# FITUR YANG DIIMPLEMENTASIKAN

1. MODULAR ROUTING (App\Config\Router)

   - Dynamic routing dengan support parameter dinamis {id}
   - HTTP Methods: GET, POST, PUT, DELETE
   - Router::dispatch() untuk execute route
   - 404 handling

2. SISTEM LOGIN & ROLE-BASED ACCESS

   - Role: Admin & User
   - Password hashing dengan BCRYPT
   - Session management
   - AuthMiddleware untuk protect routes
   - Redirect otomatis berdasarkan role

3. CRUD OPERATIONS

   USERS (Admin Panel):

   - Create: Registrasi User
   - Read: List & Detail User
   - Update: Edit User (name, email, role)
   - Delete: Hapus User

   CARS (Admin Panel):

   - Create: Tambah Mobil Baru
   - Read: List & Detail Mobil
   - Update: Edit Mobil
   - Delete: Hapus Mobil

4. FILTER & PENCARIAN

   Users:

   - Filter by nama/email (search)
   - Filter by role (admin/user)

   Cars:

   - Filter by brand
   - Filter by type (SUV, Sedan, MPV, Hatchback)
   - Filter by status (available, rented, maintenance)
   - Filter by price range (min-max)
   - Filter by year
   - Advanced search (keyword dalam brand, model, type)

5. PAGINATION

   - Per page: 10 items
   - Navigasi: First, Previous, Page Numbers, Next, Last
   - Preserved filter saat navigasi

6. OOP ARCHITECTURE (PHP)

   Controllers:

   - Namespace: App\Controllers
   - Request handling & response
   - Model injection
   - Middleware checking

   Models:

   - Namespace: App\Models
   - Database abstraction (PDO)
   - Query builder methods
   - Data validation & sanitization

   Middlewares:

   - Namespace: App\Middlewares
   - Authentication checks
   - Authorization checks
   - Role-based access control

# DATABASE SCHEMA

Tabel: users

- id (INT, PRIMARY KEY, AUTO_INCREMENT)
- name (VARCHAR(255))
- email (VARCHAR(255), UNIQUE)
- password (VARCHAR(255), BCRYPT HASHED)
- role (ENUM: 'admin', 'user')
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)

Tabel: cars

- id (INT, PRIMARY KEY, AUTO_INCREMENT)
- brand (VARCHAR(100))
- model (VARCHAR(100))
- year (INT)
- type (VARCHAR(50))
- price_per_day (DECIMAL(10,2))
- seats (INT)
- transmission (VARCHAR(50))
- fuel (VARCHAR(50))
- status (ENUM: 'available', 'rented', 'maintenance')
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
- Indexes: status, type, brand

# ROUTES MAPPING

PUBLIC ROUTES:
GET / → HomeController@index
GET /login → AuthController@loginPage
POST /login → AuthController@login
GET /register → AuthController@registerPage
POST /register → AuthController@register
GET /logout → AuthController@logout

ADMIN ROUTES (Protected - Admin Only):
GET /admin/dashboard → AdminController@dashboard
GET /admin/users → AdminController@users (List + Pagination + Filter)
GET /admin/users/{id} → AdminController@userDetail
POST /admin/users/{id} → AdminController@editUser
GET /admin/users/{id}/delete → AdminController@deleteUser
GET /admin/cars → AdminController@cars (List + Pagination + Filter)
GET /admin/cars/create → AdminController@createCar (Form)
POST /admin/cars → AdminController@createCar (Save)
GET /admin/cars/{id} → AdminController@carDetail
POST /admin/cars/{id} → AdminController@editCar
GET /admin/cars/{id}/delete → AdminController@deleteCar

USER ROUTES (Protected - Authenticated Users):
GET /user/dashboard → UserController@dashboard
GET /user/cars → UserController@browseCars (Search + Filter + Pagination)
GET /user/cars/{id} → UserController@carDetail
GET /user/profile → UserController@profile

# URL REWRITING (.htaccess)

Root .htaccess:

- Redirect semua request ke public/index.php?route=...
- Menggunakan mod_rewrite

Public .htaccess:

- Izinkan file dan folder yang ada
- Redirect ke index.php untuk request lainnya
- Security: deny access ke index.php directly

# DEMO CREDENTIALS

Admin:

- Email: admin@sewacar.com
- Password: password123

User:

- Email: user@sewacar.com
- Password: password123

Note: Password sudah di-hash menggunakan bcrypt dalam database

# INSTALASI & SETUP

1. Import database:

   - Buka phpMyAdmin
   - Buat database baru: sewacar_app
   - Import file: database/sewacar_app.sql

2. Konfigurasi Database (app/config/Database.php):

   - Ubah $host sesuai server Anda
   - Ubah $user sesuai user database
   - Ubah $password sesuai password database

3. Aktifkan mod_rewrite di Apache:

   - Pastikan LoadModule rewrite_module ada
   - Pastikan AllowOverride All di Virtual Host

4. Akses melalui browser:
   - http://localhost/sewacar/public/index.php?route=login
   - atau dengan rewrite: http://localhost/sewacar/login

# FITUR-FITUR LANJUTAN

✓ OOP Architecture dengan PHP Namespaces
✓ PSR-4 Autoloader
✓ Modular Router dengan Dynamic Routes
✓ PDO Database Abstraction
✓ Prepared Statements (SQL Injection Prevention)
✓ Role-Based Access Control
✓ CRUD Operations
✓ Advanced Search & Filtering
✓ Pagination
✓ Session Management
✓ Password Hashing (BCRYPT)
✓ Error Handling & Validation
✓ Clean Code dengan Separation of Concerns

# NOTES

1. UI/UX tidak diubah dari original project, hanya ditambahkan admin panel
2. Password di database perlu di-hash menggunakan bcrypt
3. Session timeout dapat diatur di php.ini
4. Untuk production, gunakan prepared statements (sudah digunakan)
5. HTTPS recommended untuk production
6. Implementasi CSRF token untuk production
7. Implementasi rate limiting untuk production

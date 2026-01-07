# Quick Start Guide - Sewacar App

## 5 Langkah Cepat untuk Mulai

### Step 1: Setup Database (2 menit)

#### Option A: Menggunakan phpMyAdmin

1. Buka: `http://localhost/phpmyadmin`
2. Klik "New" → Buat database `sewacar_app`
3. Klik tab "Import" → Pilih `database/sewacar_app.sql`
4. Klik "Import"
5. ✅ Done!

#### Option B: Menggunakan Command Line

```bash
# Windows Command Prompt
mysql -u root -p < database/sewacar_app.sql

# Masukkan password MySQL Anda saat diminta
```

#### Option C: Menggunakan Navicat/DBeaver

1. Open SQL File: `database/sewacar_app.sql`
2. Execute
3. ✅ Done!

---

### Step 2: Konfigurasi Database (1 menit)

Edit: `app/config/Database.php`

```php
// Baris 6-11, sesuaikan dengan setting MySQL Anda
private $host = 'localhost';        // Usually 'localhost'
private $db = 'sewacar_app';          // Database name you created
private $user = 'root';             // Your MySQL username
private $password = '';             // Your MySQL password (if any)
private $charset = 'utf8mb4';       // Keep as is
```

**Contoh (jika pakai password):**

```php
private $password = 'your_mysql_password';
```

---

### Step 3: Aktifkan Apache mod_rewrite (5 menit)

#### Jika Pakai XAMPP:

1. Buka: `C:\xampp\apache\conf\httpd.conf`
2. Cari: `#LoadModule rewrite_module modules/mod_rewrite.so`
3. Hapus `#` di depannya jadi: `LoadModule rewrite_module modules/mod_rewrite.so`
4. Save & Restart Apache
5. ✅ Done!

#### Jika Shared Hosting:

- Contact provider → Minta enable mod_rewrite
- Atau akses via: `http://domain.com/public/index.php?route=login`

---

### Step 4: Start & Access (1 menit)

1. **Pastikan Apache & MySQL running**

2. **Access aplikasi:**

   ```
   http://localhost/sewacar/public/index.php?route=login
   ```

3. **Atau dengan .htaccess (jika enabled):**
   ```
   http://localhost/sewacar/login
   ```

---

### Step 5: Login & Explore (2 menit)

**Admin Login:**

```
Email: admin@sewacar.com
Password: password123
```

**User Login:**

```
Email: user@sewacar.com
Password: password123
```

---

## 📍 Main Pages

### Admin Panel

- **Dashboard:** `/admin/dashboard`
- **User Management:** `/admin/users`
- **Car Management:** `/admin/cars`

### User Panel

- **Dashboard:** `/user/dashboard`
- **Browse Cars:** `/user/cars`
- **Profile:** `/user/profile`

### Public

- **Login:** `/login`
- **Register:** `/register`

---

## 🎯 Fitur yang Bisa Dicoba

### Admin Features

- ✅ Lihat statistik (total users & cars)
- ✅ Manage users (CRUD)
- ✅ Search & filter users
- ✅ Pagination users
- ✅ Manage cars (CRUD)
- ✅ Filter cars by brand, type, status, price, year
- ✅ Pagination cars

### User Features

- ✅ Lihat dashboard dengan available cars
- ✅ Browse semua cars
- ✅ Search cars by keyword
- ✅ Filter cars by type, price
- ✅ Pagination cars
- ✅ Lihat car detail
- ✅ Lihat user profile

### Public Features

- ✅ Register akun baru
- ✅ Login
- ✅ Logout

---

## 🔍 Testing Scenarios

### Scenario 1: Browse Cars (User)

1. Login as user: `user@sewacar.com`
2. Go to: `Dashboard` → Click `Jelajahi Mobil`
3. Try search by typing "toyota"
4. Try filter by type "SUV"
5. Try filter by price (min: 300000, max: 500000)
6. Try pagination (click page 2, 3, etc)
7. Click car detail to see details

### Scenario 2: Manage Users (Admin)

1. Login as admin: `admin@sewacar.com`
2. Go to: `Dashboard` → Click `Manajemen User`
3. Try search user by name "john"
4. Try filter by role "admin"
5. Try edit user (click Edit button)
6. Try pagination
7. Change user role from user to admin (or vice versa)

### Scenario 3: Manage Cars (Admin)

1. Stay admin login
2. Go to: `Manajemen Mobil`
3. Click `+ Tambah Mobil` to add new car
4. Fill the form and submit
5. Try filter by brand "Toyota"
6. Try filter by multiple filters at once
7. Edit existing car
8. Delete a car

### Scenario 4: Authentication

1. Try access `/admin/dashboard` without login → Should redirect to login
2. Login as user, try access admin panel → Should show 403 error
3. Logout and verify session is destroyed

---

## 📝 Common Issues & Solutions

| Issue                      | Solution                                           |
| -------------------------- | -------------------------------------------------- |
| 404 errors                 | Check .htaccess files, enable mod_rewrite          |
| Database connection failed | Check Database.php config, verify MySQL running    |
| Can't login                | Check database has users table with demo data      |
| Session not working        | Check storage/sessions folder has write permission |
| CSS/JS not loading         | Clear browser cache or use Ctrl+Shift+Delete       |
| Password login wrong       | Database needs correct bcrypt hash                 |

---

## 🚀 Next Steps

### After Quick Start:

1. Read `DOCUMENTATION.md` for detailed info
2. Read `SETUP.md` for production setup
3. Read `API.md` for all endpoints
4. Read `README-APP.md` for architecture details
5. Explore the code structure
6. Try modifying existing features
7. Try adding new features

### Want to Add New Feature?

1. Create controller in `app/controllers/`
2. Create model in `app/models/` (if needed)
3. Create view in `app/views/`
4. Add routes in `public/index.php`
5. Test!

---

## 💡 Pro Tips

### Using Helper Functions

```php
// In your views or controllers
sanitize($user_input);          // Prevent XSS
formatCurrency(300000);         // Rp 300.000
formatDate('2024-01-06');       // 06 Jan 2024
isValidEmail('test@example.com');
```

### Database Queries

```php
// Always use prepared statements
$query = "SELECT * FROM cars WHERE brand = :brand";
$stmt = $this->db->prepare($query);
$stmt->execute([':brand' => 'Toyota']);
```

### Session Management

```php
// Check if user logged in
if (isset($_SESSION['user_id'])) {
    echo "Welcome " . $_SESSION['name'];
}

// Check role
if ($_SESSION['role'] === 'admin') {
    // Show admin-only content
}
```

### URL Parameters

```php
// Get page number from URL
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Get search query
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
```

---

## 📊 Demo Data

### Users

| Email           | Password    | Role  |
| --------------- | ----------- | ----- |
| admin@sewacar.com | password123 | Admin |
| user@sewacar.com  | password123 | User  |

### Cars (10 demo cars)

- Toyota Avanza 2023 (Rp 300.000/hari)
- Honda CR-V 2022 (Rp 450.000/hari)
- Daihatsu Sigra 2023 (Rp 250.000/hari)
- ... and 7 more cars

---

## ✅ Verification Checklist

After completing setup, verify:

- [ ] Database `sewacar_app` created
- [ ] Tables `users` and `cars` exist
- [ ] Demo data imported (2 users, 10 cars)
- [ ] Database.php configured correctly
- [ ] Apache mod_rewrite enabled
- [ ] Can access login page
- [ ] Can login as admin
- [ ] Can login as user
- [ ] Can see admin dashboard
- [ ] Can see user dashboard
- [ ] Can browse cars
- [ ] Can search cars
- [ ] Can filter cars
- [ ] Pagination works
- [ ] Can manage users (admin only)
- [ ] Can manage cars (admin only)
- [ ] Logout works

---

## 🆘 Need Help?

1. **Check SETUP.md** - Detailed setup guide
2. **Check DOCUMENTATION.md** - Complete documentation
3. **Check API.md** - All endpoint references
4. **Check code comments** - Inline documentation in PHP files
5. **Check helper functions** - `app/helpers.php`

---

## 🎓 Learning Resources

- **PHP OOP:** https://www.php.net/manual/en/language.oop5.php
- **PDO Tutorial:** https://www.php.net/manual/en/pdo.prepared-statements.php
- **MySQL:** https://dev.mysql.com/doc/
- **HTTP Methods:** https://developer.mozilla.org/en-US/docs/Web/HTTP/Methods

---

## 📱 File Structure Reminder

```
sewacar/
├── app/config/Database.php      ← EDIT THIS (database config)
├── app/config/Router.php        ← Routes mapping
├── app/controllers/             ← Business logic
├── app/models/                  ← Database operations
├── app/views/                   ← HTML templates
├── public/index.php             ← Entry point
├── database/sewacar_app.sql       ← IMPORT THIS (database schema)
└── ...
```

---

**Version:** 1.0.0  
**Last Updated:** 2026-01-06  
**Estimated Time:** ~15 minutes to full setup

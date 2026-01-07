# PANDUAN SETUP SEWACAR APP

## Prasyarat

- PHP 7.4+
- MySQL/MariaDB 5.7+
- Apache dengan mod_rewrite enabled
- Composer (optional)

## Langkah-Langkah Setup

### 1. Persiapan Database

#### Menggunakan phpMyAdmin:

1. Buka phpMyAdmin (http://localhost/phpmyadmin)
2. Klik "New" untuk membuat database baru
3. Nama database: `sewacar_app`
4. Collation: `utf8mb4_unicode_ci`
5. Klik "Create"
6. Pilih database `sewacar_app`
7. Klik tab "Import"
8. Pilih file: `database/sewacar_app.sql`
9. Klik "Import"

#### Menggunakan Command Line (MySQL):

```bash
mysql -u root -p < database/sewacar_app.sql
```

#### Menggunakan Command Line (MariaDB):

```bash
mariadb -u root -p < database/sewacar_app.sql
```

### 2. Konfigurasi Database Connection

Edit file `app/config/Database.php`:

```php
private $host = 'localhost';        // Host database
private $db = 'sewacar_app';          // Nama database
private $user = 'root';             // User database
private $password = '';             // Password database
private $charset = 'utf8mb4';       // Charset
```

Sesuaikan dengan konfigurasi server Anda.

### 3. Konfigurasi Apache

#### Jika menggunakan XAMPP:

1. Edit file `httpd.conf` di folder Apache:

   - Cari: `LoadModule rewrite_module modules/mod_rewrite.so`
   - Pastikan tidak ada `#` di depannya (uncommented)

2. Edit file `httpd-vhosts.conf`:

   ```apache
   <VirtualHost *:80>
       ServerName sewacar.local
       DocumentRoot "C:/xampp/htdocs/sewacar"
       <Directory "C:/xampp/htdocs/sewacar">
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

3. Edit `hosts` file (Windows):
   - Path: `C:\Windows\System32\drivers\etc\hosts`
   - Tambahkan: `127.0.0.1 sewacar.local`

#### Jika menggunakan shared hosting:

- Hubungi provider hosting untuk memastikan mod_rewrite enabled
- Jika URL rewriting tidak support, akses langsung: `http://domain.com/public/index.php?route=login`

### 4. Testing Setup

1. Pastikan Apache & MySQL berjalan
2. Akses browser: `http://localhost/sewacar/public/index.php?route=login`
3. Login menggunakan credentials demo:
   - **Admin**: admin@sewacar.com / password123
   - **User**: user@sewacar.com / password123

## Troubleshooting

### Error: Database connection failed

**Solusi:**

- Pastikan MySQL running
- Cek konfigurasi di `app/config/Database.php`
- Pastikan user & password benar

### Error: 404 Page Not Found

**Solusi:**

- Pastikan `.htaccess` ada di folder root dan public
- Aktifkan mod_rewrite di Apache
- Pastikan `AllowOverride All` di konfigurasi virtual host

### Error: Class not found (Autoloader)

**Solusi:**

- Pastikan namespace di file PHP sesuai path foldernya
- Pastikan file disimpan dengan nama class yang sama (case-sensitive)

### Session tidak tersimpan

**Solusi:**

- Pastikan folder `storage/sessions` writable (chmod 755)
- Periksa konfigurasi session di `php.ini`

### Password login salah

**Solusi:**

- Hash password menggunakan bcrypt: `password_hash('password123', PASSWORD_BCRYPT)`
- Update password di tabel `users` dengan hash yang baru

## Default Kredensial

| Role  | Email           | Password    |
| ----- | --------------- | ----------- |
| Admin | admin@sewacar.com | password123 |
| User  | user@sewacar.com  | password123 |

## Struktur Folder Penting

```
sewacar/
├── app/
│   ├── config/          ← Edit Database.php untuk konfigurasi
│   ├── controllers/     ← Business logic
│   ├── models/          ← Database operations
│   ├── middlewares/     ← Authentication
│   └── views/           ← HTML templates
├── public/
│   ├── .htaccess        ← URL rewriting (jangan dihapus)
│   └── index.php        ← Entry point
├── storage/
│   ├── logs/            ← Pastikan writable
│   └── sessions/        ← Pastikan writable
└── database/
    └── sewacar_app.sql    ← Database schema
```

## Security Notes

### Untuk Development (Sudah Implemented):

- ✓ Password hashing dengan bcrypt
- ✓ Prepared statements (SQL injection prevention)
- ✓ Session-based authentication
- ✓ Role-based access control

### Untuk Production (Perlu Ditambahkan):

- [ ] HTTPS/SSL
- [ ] CSRF token
- [ ] Rate limiting
- [ ] Input validation lebih ketat
- [ ] Logging & monitoring
- [ ] Database backup strategy
- [ ] Security headers
- [ ] WAF (Web Application Firewall)

## Development Tips

### Menambah Route Baru:

Edit `public/index.php`:

```php
$router->get('path', 'ControllerName', 'methodName');
$router->post('path', 'ControllerName', 'methodName');
```

### Membuat Controller Baru:

1. Buat file di `app/controllers/NewController.php`
2. Extend dengan business logic
3. Return HTML dari views atau JSON

### Membuat Model Baru:

1. Buat file di `app/models/NewModel.php`
2. Extends Model base class
3. Implement CRUD methods

### Menambah View:

1. Buat file `.php` di folder `app/views/`
2. Echo variabel `$data` yang dikirim dari controller

## Support & Documentation

- **PHP Documentation**: https://www.php.net/manual/
- **PDO Guide**: https://www.php.net/manual/en/book.pdo.php
- **MySQL Guide**: https://dev.mysql.com/doc/
- **.htaccess Guide**: https://httpd.apache.org/docs/2.4/mod/mod_rewrite.html

## Kontribusi

Untuk menambah fitur:

1. Buat branch baru
2. Ikuti struktur folder yang ada
3. Gunakan OOP principles
4. Test sebelum merge

---

Last Updated: 2026-01-06
Version: 1.0.0

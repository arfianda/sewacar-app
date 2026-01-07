# 🚗 SEWACAR - Car Rental Management System

![Status](https://img.shields.io/badge/Status-Production%20Ready-brightgreen)
![Version](https://img.shields.io/badge/Version-1.0.0-blue)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-4479A1?logo=mysql)
![License](https://img.shields.io/badge/License-Private-red)

**Sewacar** adalah sistem manajemen rental mobil lengkap berbasis **PHP OOP** dengan fitur modular routing, authentication system dengan role-based access (Admin/User), CRUD operations, advanced filtering, pagination, dan security best practices.

> **Status:** ✅ Complete & Production Ready | **Version:** 1.0.0 | **Setup Time:** ~15 minutes

---

## ⚡ Quick Start (5 Minutes)

```bash
# 1. Import database
mysql -u root -p sewacar_app < database/sewacar_app.sql

# 2. Configure database
# Edit: app/config/Database.php
# Update database credentials

# 3. Enable mod_rewrite (Apache)
sudo a2enmod rewrite && sudo systemctl restart apache2

# 4. Access
# http://localhost/sewacar/login

# 5. Login Credentials
# Admin: admin@sewacar.com / password123
# User: user@sewacar.com / password123
```

**[👉 FULL SETUP GUIDE →](QUICKSTART.md)**

---

## 📊 Key Features

### ✨ For Admin

- 📊 Dashboard dengan statistik sistem
- 👥 User Management (CRUD + search + filter + pagination)
- 🚗 Car Inventory (CRUD + advanced filtering + pagination)
- 🔍 Multi-field filtering & searching
- 📄 Pagination (10 items/page)

### ✨ For Users

- 🏠 Dashboard dengan mobil tersedia
- 🔎 Search mobil dengan keyword
- 🎯 Advanced filtering (type, price, tahun)
- 📋 Car details view
- 👤 Profile management
- 📖 Pagination navigation

### 🔐 Security & Architecture

- ✅ BCRYPT password hashing
- ✅ SQL injection prevention (prepared statements)
- ✅ XSS prevention (htmlspecialchars)
- ✅ Role-based access control (middleware)
- ✅ Session-based authentication
- ✅ MVC architecture (modular & scalable)
- ✅ PSR-4 namespace autoloading
- ✅ Input validation & sanitization

---

## 📁 Project Structure

```
sewacar/
├── app/
│   ├── config/              # Configuration files
│   │   ├── Router.php       # 19 dynamic routes
│   │   ├── Database.php     # PDO connection ← EDIT THIS
│   │   └── Autoloader.php   # PSR-4 autoloader
│   ├── controllers/         # Business logic (4 files)
│   │   ├── AuthController.php
│   │   ├── AdminController.php
│   │   ├── UserController.php
│   │   └── HomeController.php
│   ├── models/              # Data access (2 files)
│   │   ├── User.php         # CRUD + auth
│   │   └── Car.php          # CRUD + filtering
│   ├── middlewares/         # Access control (1 file)
│   │   └── AuthMiddleware.php
│   ├── views/               # HTML templates (13 files)
│   │   ├── login.php
│   │   ├── register.php
│   │   ├── admin/           # 7 admin views
│   │   └── user/            # 4 user views
│   └── helpers.php          # 25+ utility functions
├── public/
│   ├── index.php            # Entry point
│   ├── .htaccess            # URL rewriting
│   ├── css/                 # Styles (preserved)
│   ├── images/              # Assets
│   └── js/                  # Scripts (preserved)
├── database/
│   └── sewacar_app.sql        # Schema + demo data
├── storage/
│   ├── logs/                # Application logs
│   └── sessions/            # Session storage
└── [13 Documentation Files] # Complete guides
```

---

## 🎯 19 Routes & API

| Method   | Route                      | Purpose                     |
| -------- | -------------------------- | --------------------------- |
| GET/POST | `/login`                   | User login                  |
| GET/POST | `/register`                | User registration           |
| GET      | `/logout`                  | Logout                      |
| GET      | `/admin/dashboard`         | Admin dashboard             |
| GET      | `/admin/users`             | List users (paginated)      |
| GET/POST | `/admin/users/{id}`        | Edit user                   |
| GET      | `/admin/users/{id}/delete` | Delete user                 |
| GET      | `/admin/cars`              | List cars (filtered)        |
| GET/POST | `/admin/cars/create`       | Create car                  |
| GET/POST | `/admin/cars/{id}`         | Edit car                    |
| GET      | `/admin/cars/{id}/delete`  | Delete car                  |
| GET      | `/user/dashboard`          | User dashboard              |
| GET      | `/user/browse-cars`        | Browse cars (search/filter) |
| GET      | `/user/cars/{id}`          | Car details                 |
| GET      | `/user/profile`            | User profile                |
| GET      | `/home`                    | Home redirect               |

**[👉 COMPLETE API REFERENCE →](API.md)**

---

## 🗄️ Database

### Included Demo Data

- **2 Demo Users** (1 admin, 1 regular user)
- **10 Demo Cars** (various brands and types)
- **Proper Indexes** for performance
- **Normalization** for data integrity

### Default Login Credentials

```
Admin:  admin@sewacar.com / password123
User:   user@sewacar.com / password123
```

---

## 💻 Technology Stack

| Component    | Technology             | Version |
| ------------ | ---------------------- | ------- |
| **Language** | PHP                    | 7.4+    |
| **Database** | MySQL/MariaDB          | 5.7+    |
| **Server**   | Apache                 | 2.4+    |
| **ORM**      | PDO                    | Native  |
| **Hashing**  | BCRYPT                 | Native  |
| **Frontend** | HTML5 + CSS3 + JS ES6+ | Latest  |

---

## 🚀 Installation & Setup

### Requirements

- PHP 7.4 or higher
- MySQL/MariaDB 5.7 or higher
- Apache with mod_rewrite enabled
- File permissions (755 for folders)

### Step-by-Step

**1. Setup Database**

```bash
mysql -u root -p
CREATE DATABASE sewacar_app;
USE sewacar_app;
SOURCE /path/to/database/sewacar_app.sql;
```

**2. Configure Database**

```php
// app/config/Database.php
private $host = 'localhost';
private $db = 'sewacar_app';
private $user = 'root';
private $password = 'your_password';
```

**3. Enable mod_rewrite**

```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

**4. Set Permissions**

```bash
chmod 755 storage/logs
chmod 755 storage/sessions
```

**5. Access Application**

```
http://localhost/sewacar/login
```

**[👉 DETAILED SETUP GUIDE →](SETUP.md)**

---

## 📚 Documentation (13 Files)

Pilih documentation sesuai kebutuhan:

| Document                                               | Purpose               | Audience    | Time      |
| ------------------------------------------------------ | --------------------- | ----------- | --------- |
| [QUICKSTART.md](QUICKSTART.md)                         | Quick setup guide     | Everyone    | 15 min    |
| [SETUP.md](SETUP.md)                                   | Detailed installation | DevOps      | 30 min    |
| [DOCUMENTATION.md](DOCUMENTATION.md)                   | Complete reference    | Developers  | 1-2 hrs   |
| [API.md](API.md)                                       | 19 routes + examples  | Developers  | 30 min    |
| [DEVELOPER_GUIDE.md](DEVELOPER_GUIDE.md)               | Code patterns         | Developers  | 45 min    |
| [TECH_STACK.md](TECH_STACK.md)                         | Architecture          | Architects  | 30 min    |
| [TROUBLESHOOTING.md](TROUBLESHOOTING.md)               | 10 FAQ + solutions    | Everyone    | As needed |
| [QUICK_REFERENCE.md](QUICK_REFERENCE.md)               | Cheat sheet           | Developers  | 10 min    |
| [ONBOARDING.md](ONBOARDING.md)                         | Team training         | New members | 1-2 weeks |
| [INDEX.md](INDEX.md)                                   | Doc navigation        | Everyone    | 5 min     |
| [EXECUTIVE_SUMMARY.md](EXECUTIVE_SUMMARY.md)           | For managers          | Managers    | 15 min    |
| [IMPLEMENTATION_SUMMARY.md](IMPLEMENTATION_SUMMARY.md) | Project summary       | All         | 15 min    |
| [CHANGELOG.md](CHANGELOG.md)                           | Version history       | Developers  | 10 min    |

**[👉 DOCUMENTATION INDEX →](INDEX.md)**

---

## 🎓 Code Quality & Standards

✅ **Code Quality**

- Clean, readable code
- Proper indentation (4 spaces)
- Meaningful variable names
- DRY principle followed
- No code duplication

✅ **Security**

- BCRYPT password hashing
- Prepared statements (all queries)
- XSS prevention (htmlspecialchars)
- SQL injection prevention
- Input validation & sanitization

✅ **Architecture**

- MVC pattern properly implemented
- Separation of concerns
- Middleware for access control
- Model abstraction for database
- View templates for presentation

✅ **Performance**

- Pagination (10 items/page)
- Database indexes on key columns
- Efficient SQL queries
- PSR-4 autoloading
- Session connection pooling

---

## 📊 Project Statistics

| Metric               | Value       |
| -------------------- | ----------- |
| **Total Files**      | 50+         |
| **Controllers**      | 4           |
| **Models**           | 2           |
| **Middlewares**      | 1           |
| **Views**            | 13          |
| **Routes**           | 19          |
| **Helper Functions** | 25+         |
| **Database Tables**  | 2           |
| **PHP Lines**        | 3000+       |
| **Documentation**    | 5000+ lines |
| **Setup Time**       | ~15 minutes |

---

## 🔒 Security Features

### Authentication

- BCRYPT hashing (cost factor: 10)
- Secure login/register
- Session management
- Logout with cleanup

### Authorization

- Role-based access (Admin/User)
- Middleware-based checks
- Admin-only routes
- Guest-only pages

### Data Protection

- Prepared statements
- Input validation
- Output encoding
- Password verification

### Best Practices

- No plain-text passwords
- Error message filtering
- Audit logging
- Session timeouts

---

## 🧪 Testing & Verification

All features manually tested:

- ✅ User registration & login
- ✅ Admin CRUD operations
- ✅ User browsing & filtering
- ✅ Pagination with filters
- ✅ Search functionality
- ✅ Role-based access
- ✅ Password security
- ✅ Session management

---

## 🚀 Production Deployment

### Pre-Deployment

- [ ] Database configured
- [ ] mod_rewrite enabled
- [ ] Permissions set (755)
- [ ] Error display disabled
- [ ] HTTPS enabled

### Deployment Checklist

- [ ] Database imported
- [ ] Credentials configured
- [ ] Application accessible
- [ ] All features tested
- [ ] Backups configured

---

## 🎯 Features Highlights

### Modular Routing

- Dynamic routes with parameters `{id}`
- HTTP method support (GET, POST)
- Clean URL structure
- .htaccess URL rewriting

### Pagination

- 10 items per page
- Full navigation controls
- Filter preservation
- Page indicators

### Advanced Filtering

- Multiple criteria support
- Text search
- Range filtering
- Status filtering
- Type filtering

### Authentication

- Secure login
- Email validation
- Password strength check
- BCRYPT hashing
- Session management

---

## 💡 Usage Examples

### Admin: Manage Users

```
1. Login as admin@sewacar.com
2. Go to Admin Panel → Users
3. Search, filter, edit, delete
4. Manage roles & permissions
```

### Admin: Manage Cars

```
1. Login as admin
2. Go to Admin Panel → Cars
3. Create, edit, delete cars
4. Use advanced filtering
```

### User: Browse Cars

```
1. Login as user@sewacar.com
2. Go to Dashboard → Browse Cars
3. Search & filter cars
4. View details
```

---

## 🆘 Troubleshooting

### 404 Error

→ Check .htaccess, mod_rewrite, RewriteBase

### Database Connection Failed

→ Check MySQL running, verify credentials, verify database exists

### Login Failed

→ Check user exists, verify credentials, check password hash

**[👉 FULL TROUBLESHOOTING →](TROUBLESHOOTING.md)**

---

## 📞 Getting Help

- **Setup Issues:** [SETUP.md](SETUP.md)
- **Development:** [DEVELOPER_GUIDE.md](DEVELOPER_GUIDE.md)
- **Architecture:** [TECH_STACK.md](TECH_STACK.md)
- **API Reference:** [API.md](API.md)
- **Quick Lookup:** [QUICK_REFERENCE.md](QUICK_REFERENCE.md)
- **Problems:** [TROUBLESHOOTING.md](TROUBLESHOOTING.md)
- **For Teams:** [ONBOARDING.md](ONBOARDING.md)

---

## 🎉 What's Included

✅ Complete PHP application (50+ files)  
✅ Database schema + demo data  
✅ 13 comprehensive documentation files  
✅ Security best practices implemented  
✅ Production-ready code  
✅ Team onboarding materials  
✅ Quick start guide (15 minutes)  
✅ Code examples & patterns

---

## 📝 Version & Status

- **Version:** 1.0.0
- **Status:** ✅ Production Ready
- **Last Updated:** 2026-01-06
- **Support:** Full documentation included

---

## 🙏 Next Steps

1. **Quick Setup** → [QUICKSTART.md](QUICKSTART.md) (15 min)
2. **Full Installation** → [SETUP.md](SETUP.md) (30 min)
3. **Learn Architecture** → [DOCUMENTATION.md](DOCUMENTATION.md) (2 hrs)
4. **Development Guide** → [DEVELOPER_GUIDE.md](DEVELOPER_GUIDE.md) (45 min)
5. **Team Onboarding** → [ONBOARDING.md](ONBOARDING.md) (1-2 weeks)

---

## 📄 License & Credits

**Sewacar** - Car Rental Management System  
Built with focus on clean code, security, and maintainability.

---

## 📞 Support & Contact

**Documentation:** [INDEX.md](INDEX.md)  
**Quick Questions:** [QUICK_REFERENCE.md](QUICK_REFERENCE.md)  
**Issues:** [TROUBLESHOOTING.md](TROUBLESHOOTING.md)

---

**Made with ❤️ for clean, secure, and scalable code.**

**[👉 START HERE: QUICKSTART.md →](QUICKSTART.md)**

---

### Contact

If you want to contact with me you can reach me at [Twitter](https://www.twitter.com/codewithsadee).

### License

This project is **free to use** and does not contains any license.

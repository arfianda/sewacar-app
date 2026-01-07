# Technology Stack & Architecture

## 🏗️ ARCHITECTURE OVERVIEW

```
┌─────────────────────────────────────────────────────┐
│                  WEB BROWSER                         │
└──────────────────────┬──────────────────────────────┘
                       │ HTTP Request
                       ▼
┌─────────────────────────────────────────────────────┐
│         APACHE SERVER + MOD_REWRITE                 │
│                .htaccess Rules                      │
│    Routes: /login, /admin/users, /user/browse     │
└──────────────────────┬──────────────────────────────┘
                       │ Rewrite to index.php
                       ▼
┌─────────────────────────────────────────────────────┐
│              public/index.php (Entry Point)         │
│  • Autoloader (PSR-4 Namespaces)                   │
│  • Session Start                                    │
│  • Route Dispatcher                                 │
└──────────────────────┬──────────────────────────────┘
                       │
      ┌────────────────┼────────────────┐
      ▼                ▼                ▼
   ROUTER          MIDDLEWARE       CONTROLLER
   Matches         Check Auth,      Business
   Routes &        Verify Role      Logic
   Parameters
                                   ┌────────────┐
                                   ▼            ▼
                                 MODEL        VIEW
                                 Data         HTML
                                 Access      Template
                                   │            │
                                   │            └──────────────┐
                                   │                           │
                                   ▼                           ▼
                            ┌──────────────────────────────────┐
                            │   RESPONSE (JSON/HTML)           │
                            └──────────────┬───────────────────┘
                                          │
                                          ▼
                                   BROWSER DISPLAYS
```

## 💾 DATABASE LAYER

### MySql/MariaDB

```
┌─────────────────────────┐
│   sewacar_app Database    │
├─────────────────────────┤
│  ┌───────────────────┐  │
│  │  users Table      │  │
│  ├───────────────────┤  │
│  │ id (PK)          │  │
│  │ name             │  │
│  │ email (UNIQUE)   │  │
│  │ password (BCRYPT)│  │
│  │ role (admin/user)│  │
│  │ created_at       │  │
│  │ updated_at       │  │
│  └───────────────────┘  │
│                         │
│  ┌───────────────────┐  │
│  │  cars Table       │  │
│  ├───────────────────┤  │
│  │ id (PK)          │  │
│  │ brand            │  │
│  │ model            │  │
│  │ year             │  │
│  │ type             │  │
│  │ price_per_day    │  │
│  │ seats            │  │
│  │ transmission     │  │
│  │ fuel             │  │
│  │ status (INDEX)   │  │
│  │ created_at       │  │
│  │ updated_at       │  │
│  └───────────────────┘  │
│                         │
│  Indexes:               │
│  • users(email)         │
│  • cars(status)         │
│  • cars(type)           │
│  • cars(brand)          │
│  • cars(year)           │
└─────────────────────────┘
```

### PDO (PHP Data Objects)

```php
┌────────────────────────────────────┐
│  app/config/Database.php           │
├────────────────────────────────────┤
│  • PDO Connection Singleton         │
│  • Error Handling (Exceptions)      │
│  • Prepared Statements Support      │
│  • Connection Pooling (Optional)    │
└────────────────────────────────────┘
         ▼
   Database::getPDO()
         ▼
   Models use $this->db->prepare()
```

## 🎯 MVC PATTERN FLOW

### REQUEST FLOW

```
1. User clicks link
   ↓
2. Apache .htaccess redirects to index.php
   ↓
3. Autoloader loads necessary classes
   ↓
4. Router matches URL pattern
   ↓
5. Middleware checks (Auth, Role)
   ↓
6. Controller instantiated & method called
   ↓
7. Model handles database operations
   ↓
8. Data passed to View
   ↓
9. HTML rendered & sent to browser
```

### EXAMPLE: User List Page

```
URL: /admin/users
    ↓
Route Matched: $router->get('admin/users', 'AdminController', 'users')
    ↓
AdminController::users() called
    ↓
AuthMiddleware::checkAdmin() verified
    ↓
$userModel->getAll(page=1, perPage=10, filters=[])
    ↓
User Model prepares SQL + executes query
    ↓
Model returns array of users + pagination data
    ↓
Controller renders: app/views/admin/users.php
    ↓
View displays table with users & pagination
    ↓
HTML sent to browser
```

## 🔐 SECURITY ARCHITECTURE

```
┌──────────────────────────────────────┐
│   1. INPUT VALIDATION                │
├──────────────────────────────────────┤
│  • isset() checks                    │
│  • trim() whitespace                 │
│  • strlen() length checks            │
│  • isValidEmail() format checks      │
│  • regex patterns                    │
└──────────────────────────────────────┘
           ↓
┌──────────────────────────────────────┐
│   2. PREPARED STATEMENTS             │
├──────────────────────────────────────┤
│  • Parameterized queries             │
│  • Parameter binding (:name, ?)      │
│  • SQL injection prevention          │
│  • Type safety                       │
└──────────────────────────────────────┘
           ↓
┌──────────────────────────────────────┐
│   3. PASSWORD SECURITY               │
├──────────────────────────────────────┤
│  • BCRYPT hashing                    │
│  • password_hash()                   │
│  • password_verify()                 │
│  • Salting automatic                 │
│  • Cost factor: 10                   │
└──────────────────────────────────────┘
           ↓
┌──────────────────────────────────────┐
│   4. SESSION MANAGEMENT              │
├──────────────────────────────────────┤
│  • session_start()                   │
│  • Session variables ($_SESSION)     │
│  • Session timeout (server config)   │
│  • Secure flag (HTTPS)               │
│  • HttpOnly flag (cookies)           │
└──────────────────────────────────────┘
           ↓
┌──────────────────────────────────────┐
│   5. OUTPUT ENCODING                 │
├──────────────────────────────────────┤
│  • htmlspecialchars()                │
│  • XSS prevention                    │
│  • Special chars escape              │
│  • Quote style control               │
└──────────────────────────────────────┘
           ↓
┌──────────────────────────────────────┐
│   6. MIDDLEWARE CHECKS               │
├──────────────────────────────────────┤
│  • Authentication required           │
│  • Authorization (role check)        │
│  • Guest-only pages                  │
│  • Access control per route          │
└──────────────────────────────────────┘
```

## 🚀 PERFORMANCE OPTIMIZATION

### Database Optimization

```
Query Pattern:
SELECT * FROM cars
→ Use indexes on: status, type, brand, year
→ Use LIMIT for pagination
→ Result: < 100ms query time

Index Strategy:
- Single Column: status (frequent filter)
- Composite: (status, year) for AND queries
- Partial: Only active records

Query Optimization:
- Avoid SELECT * (specify columns)
- Use JOIN instead of multiple queries
- Add LIMIT & OFFSET for pagination
```

### PHP Optimization

```
Memory Management:
- PSR-4 autoloader (load only needed)
- No unnecessary includes
- Unset large variables if needed

Execution Time:
- Optimize loops (avoid N+1)
- Cache query results if repeated
- Early return from functions
- Lazy load data when possible
```

### Frontend Optimization

```
Asset Handling:
- Existing CSS in assets/css/style.css
- Existing JS in assets/js/script.js
- No modification = fast load

Pagination:
- 10 items per page
- Reduces memory & rendering
- Faster page load
```

## 📦 NAMESPACE & AUTOLOADING

```
PSR-4 Standard Structure:
Namespace: App\Models\
File Location: app/models/

Namespace: App\Controllers\
File Location: app/controllers/

Namespace: App\Config\
File Location: app/config/

Namespace: App\Middlewares\
File Location: app/middlewares/

Autoloader converts:
App\Models\User
    ↓
app/models/User.php (case-insensitive)
    ↓
require_once($filePath)
```

## 🔄 REQUEST/RESPONSE CYCLE

### Complete HTTP Request Flow

```
1. USER ACTION
   Click link: /admin/users?search=john&page=2

2. BROWSER SENDS REQUEST
   GET /admin/users?search=john&page=2 HTTP/1.1

3. APACHE PROCESSING
   .htaccess Rule 1: RewriteBase /sewacar
   .htaccess Rule 2: RewriteRule ^(.+)$ public/index.php [QSA,L]
   Result: /public/index.php?search=john&page=2

4. PHP EXECUTION
   a) Load Autoloader
   b) Start Session
   c) Parse URL: /admin/users
   d) Route Matching: 'admin/users' pattern matched
   e) Route Found: AdminController -> users() method
   f) Middleware Check: AuthMiddleware::checkAdmin()
      - Check $_SESSION['user_id'] exists
      - Check $_SESSION['role'] === 'admin'
   g) Controller Instantiation: new AdminController()
   h) Method Call: $controller->users()

5. CONTROLLER LOGIC
   - Get query params: $_GET['search'], $_GET['page']
   - Calculate offset: (page-1) * 10
   - Call Model: $userModel->getAll($page, 10, ['search'=>'john'])

6. MODEL DATABASE QUERY
   $query = "SELECT * FROM users WHERE name LIKE :search LIMIT 10 OFFSET 0"
   $stmt = $db->prepare($query)
   $stmt->execute([':search' => '%john%'])
   $result = $stmt->fetchAll(PDO::FETCH_ASSOC)
   Return: Array of users

7. PAGINATION CALCULATION
   - Total users matching: $total = $userModel->countAll(['search'=>'john'])
   - Total pages: ceil($total / 10)
   - Current page: 2
   - Has previous: true, Has next: true/false

8. DATA TO VIEW
   $data = [
       'users' => [...array of users...],
       'currentPage' => 2,
       'totalPages' => 5,
       'search' => 'john'
   ]

9. VIEW RENDERING
   - Load: app/views/admin/users.php
   - Extract $data into variables
   - Render HTML with PHP
   - Output: <html>...</html>

10. RESPONSE SENT
    HTTP/1.1 200 OK
    Content-Type: text/html; charset=utf-8
    Content-Length: 15234

    <html>
        <head>...</head>
        <body>
            <!-- User list table -->
            <table>...</table>
            <!-- Pagination links -->
            <ul class="pagination">
                <li><a href="?search=john&page=1">1</a></li>
                <li><a href="?search=john&page=2" class="active">2</a></li>
                ...
            </ul>
        </body>
    </html>

11. BROWSER RENDERING
    - Parse HTML
    - Load CSS (assets/css/style.css)
    - Load JS (assets/js/script.js)
    - Render page
    - Display to user
```

## 🛠️ TECHNOLOGY VERSIONS

| Component   | Recommended | Tested    |
| ----------- | ----------- | --------- |
| PHP         | 7.4+        | 7.4 - 8.1 |
| MySQL       | 5.7+        | 5.7 - 8.0 |
| Apache      | 2.4+        | 2.4.x     |
| mod_rewrite | Built-in    | Yes       |
| PDO         | Native      | Yes       |
| HTML        | HTML5       | Yes       |
| CSS         | CSS3        | Yes       |
| JavaScript  | ES6+        | Yes       |

## 📊 PERFORMANCE METRICS

### Target Performance

| Metric         | Target  | Actual            |
| -------------- | ------- | ----------------- |
| Page Load Time | < 500ms | Depends on server |
| Database Query | < 100ms | With indexes      |
| Rendering      | < 200ms | Static HTML       |
| TTFB           | < 300ms | Server response   |
| Total Page     | < 1s    | Average case      |

### Optimization Opportunities

1. **Database**

   - Current: Single queries per operation
   - Future: Caching layer (Redis)
   - Future: Query optimization
   - Future: Database replication

2. **Frontend**

   - Current: Keep as is (fast static assets)
   - Future: CSS/JS minification
   - Future: Image optimization
   - Future: CDN for static files

3. **Server**
   - Current: Single server
   - Future: Load balancing
   - Future: Caching headers
   - Future: Gzip compression

## 🔌 EXTENSIBILITY

The architecture supports easy extensions:

```
Add New Module:
1. Create Model (app/models/Module.php)
2. Create Controller (app/controllers/ModuleController.php)
3. Create Views (app/views/admin/module-*.php)
4. Add Routes (public/index.php)
5. Create Database Table (database/...)
6. Add Helper Functions (app/helpers.php)
7. Create Tests (tests/...)

Add New Middleware:
1. Create Middleware class (app/middlewares/CustomMiddleware.php)
2. Add static method (checkSomething())
3. Call in controller __construct()

Add New Helper:
1. Add function to app/helpers.php
2. Use anywhere in application
3. Document with comments
```

## 🧪 TESTING APPROACH

```
Manual Testing Path:
1. Register new user
2. Login as user
3. Browse cars with filters
4. Login as admin
5. Manage users (CRUD)
6. Manage cars (CRUD)
7. Test pagination
8. Test search
9. Test role-based access
10. Logout

Automated Testing (Future):
- PHPUnit for unit tests
- Selenium for integration tests
- Coverage: > 80%
```

---

**Last Updated:** 2026-01-06  
**Architecture Version:** 1.0  
**Stability:** Production Ready

# API Documentation - Sewacar App

## Base URL

- Development: `http://localhost/sewacar/public/index.php?route=`
- Production: `http://domain.com/` (dengan .htaccess)

## Authentication

Semua endpoint yang memerlukan autentikasi menggunakan **Session-based Authentication**.

### Login

```
POST /login
Content-Type: application/x-www-form-urlencoded

email=user@example.com&password=password123
```

**Response (Success):**

```
Redirect ke dashboard sesuai role (admin atau user)
Session variables diset:
- $_SESSION['user_id']
- $_SESSION['name']
- $_SESSION['email']
- $_SESSION['role']
```

**Response (Error):**

```
Redirect ke /login dengan error message di session
```

---

## USER ENDPOINTS

### 1. Register User

**Route:** `POST /register`

**Parameters:**

```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "confirm_password": "password123"
}
```

**Validation:**

- name: Required, string
- email: Required, valid email, unique
- password: Required, min 3 chars, match confirm_password

**Response (Success):**

- Status: 302 Redirect to /login
- Message: "Registrasi berhasil, silakan login"

**Response (Error):**

- Status: 302 Redirect to /register
- Message: Error message (email exists, password mismatch, dll)

---

### 2. Login User

**Route:** `POST /login`

**Parameters:**

```json
{
  "email": "user@example.com",
  "password": "password123"
}
```

**Validation:**

- email: Required, valid email
- password: Required

**Response (Success):**

- Status: 302 Redirect to dashboard
- Session created with user data

**Response (Error):**

- Status: 302 Redirect to /login
- Message: "Email atau password salah"

---

### 3. Logout

**Route:** `GET /logout`

**Parameters:** None

**Response:**

- Status: 302 Redirect to /login
- Session destroyed
- Message: "Logout berhasil"

---

## ADMIN ENDPOINTS

**Requirement:** Role = 'admin'

### User Management

#### 1. List Users (dengan Pagination & Filter)

**Route:** `GET /admin/users`

**Parameters (Query String):**

```
?page=1&search=john&role=user
```

- `page`: Integer (default: 1)
- `search`: String - search by name or email
- `role`: 'admin' | 'user' | '' (all)

**Response:**

```php
$data = [
    'users' => [
        [
            'id' => 1,
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'role' => 'user',
            'created_at' => '2024-01-06 10:30:00'
        ]
    ],
    'currentPage' => 1,
    'totalPages' => 5,
    'totalUsers' => 45,
    'search' => 'john',
    'role' => 'user'
]
```

---

#### 2. Get User Detail

**Route:** `GET /admin/users/{id}`

**Parameters:**

- `id`: Integer - User ID (from URL)

**Response:**

```php
$data = [
    'user' => [
        'id' => 1,
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'role' => 'user',
        'created_at' => '2024-01-06 10:30:00'
    ]
]
```

---

#### 3. Update User

**Route:** `POST /admin/users/{id}`

**Parameters (Form Data):**

```json
{
  "name": "John Updated",
  "email": "john.updated@example.com",
  "role": "admin"
}
```

**Validation:**

- name: Required, string
- email: Required, valid email, unique (exclude current user)
- role: Required, 'admin' | 'user'

**Response (Success):**

- Status: 302 Redirect to /admin/users
- Message: "User berhasil diupdate"

**Response (Error):**

- Status: 302 Redirect to /admin/users/{id}
- Message: Error details

---

#### 4. Delete User

**Route:** `GET /admin/users/{id}/delete`

**Parameters:**

- `id`: Integer - User ID

**Validation:**

- Cannot delete yourself
- User must exist

**Response (Success):**

- Status: 302 Redirect to /admin/users
- Message: "User berhasil dihapus"

**Response (Error):**

- Status: 302 Redirect to /admin/users
- Message: "Tidak dapat menghapus user sendiri" or error details

---

### Car Management

#### 1. List Cars (dengan Pagination & Filter)

**Route:** `GET /admin/cars`

**Parameters (Query String):**

```
?page=1&brand=Toyota&type=SUV&status=available&min_price=0&max_price=500000&year=2023
```

- `page`: Integer (default: 1)
- `brand`: String - filter by brand
- `type`: 'SUV' | 'Sedan' | 'MPV' | 'Hatchback' | '' (all)
- `status`: 'available' | 'rented' | 'maintenance' | '' (all)
- `min_price`: Integer
- `max_price`: Integer
- `year`: Integer

**Response:**

```php
$data = [
    'cars' => [
        [
            'id' => 1,
            'brand' => 'Toyota',
            'model' => 'Avanza',
            'year' => 2023,
            'type' => 'MPV',
            'price_per_day' => 300000,
            'seats' => 7,
            'transmission' => 'Manual',
            'fuel' => 'Bensin',
            'status' => 'available',
            'created_at' => '2024-01-06 10:30:00'
        ]
    ],
    'currentPage' => 1,
    'totalPages' => 3,
    'totalCars' => 25,
    'filters' => {
        'brand' => 'Toyota',
        'type' => 'SUV',
        'status' => 'available',
        'min_price' => 0,
        'max_price' => 500000,
        'year' => 2023
    }
]
```

---

#### 2. Create Car (Form Page)

**Route:** `GET /admin/cars/create`

**Response:** HTML form with fields:

- brand, model, year, type
- price_per_day, seats
- transmission, fuel, status

---

#### 3. Store Car (Create)

**Route:** `POST /admin/cars`

**Parameters (Form Data):**

```json
{
  "brand": "Toyota",
  "model": "Avanza",
  "year": 2023,
  "type": "MPV",
  "price_per_day": 300000,
  "seats": 7,
  "transmission": "Manual",
  "fuel": "Bensin",
  "status": "available"
}
```

**Validation:**

- brand: Required
- model: Required
- year: Required
- type: Required
- price_per_day: Required
- seats: Required
- transmission: Required
- fuel: Required
- status: Default 'available'

**Response (Success):**

- Status: 302 Redirect to /admin/cars
- Message: "Mobil berhasil ditambahkan"

---

#### 4. Get Car Detail

**Route:** `GET /admin/cars/{id}`

**Response:**

```php
$data = [
    'car' => [
        'id' => 1,
        'brand' => 'Toyota',
        'model' => 'Avanza',
        'year' => 2023,
        'type' => 'MPV',
        'price_per_day' => 300000,
        'seats' => 7,
        'transmission' => 'Manual',
        'fuel' => 'Bensin',
        'status' => 'available'
    ]
]
```

---

#### 5. Update Car

**Route:** `POST /admin/cars/{id}`

**Parameters:** Same as Create Car

**Response:**

- Same as Create Car response

---

#### 6. Delete Car

**Route:** `GET /admin/cars/{id}/delete`

**Response (Success):**

- Status: 302 Redirect to /admin/cars
- Message: "Mobil berhasil dihapus"

---

## USER ENDPOINTS (Authenticated Users)

### 1. Dashboard

**Route:** `GET /user/dashboard`

**Response:**

- Shows available cars
- User welcome message

---

### 2. Browse Cars (Search & Filter & Pagination)

**Route:** `GET /user/cars`

**Parameters:**

```
?page=1&search=toyota&type=SUV&min_price=0&max_price=500000
```

- `page`: Integer
- `search`: String - search by brand, model, type
- `type`: Car type filter
- `min_price`: Minimum price
- `max_price`: Maximum price

**Response:**

```php
$data = [
    'cars' => [/* array of cars */],
    'currentPage' => 1,
    'totalPages' => 5,
    'totalCars' => 45,
    'search' => 'toyota',
    'filters' => [/* filter values */]
]
```

---

### 3. Car Detail

**Route:** `GET /user/cars/{id}`

**Response:**

- Car details with booking button

---

### 4. User Profile

**Route:** `GET /user/profile`

**Response:**

- User information display

---

## Error Handling

### 401 Unauthorized

```
Error: User not authenticated
Redirect: /login
```

### 403 Forbidden

```
Error: User doesn't have permission
Status: 403 HTTP
Message: "Access Denied: Admin only"
```

### 404 Not Found

```
HTTP Status: 404
Message: "404 - Page Not Found"
```

---

## Status Codes

| Code | Meaning                            |
| ---- | ---------------------------------- |
| 200  | OK - Request successful            |
| 302  | Found - Redirect                   |
| 400  | Bad Request - Validation error     |
| 401  | Unauthorized - Need authentication |
| 403  | Forbidden - Permission denied      |
| 404  | Not Found - Resource not found     |
| 500  | Internal Server Error              |

---

## Rate Limiting

Currently: No rate limiting implemented
Recommendation: Implement for production

---

## CORS

Not applicable (server-side application)

---

## Pagination

**Default per_page:** 10 items

**Example:**

```
Page 1: items 1-10
Page 2: items 11-20
Page 3: items 21-30
```

**Calculation:**

```php
$offset = ($page - 1) * $perPage;
$totalPages = ceil($totalItems / $perPage);
```

---

## Filtering

### Available Filters

**Users:**

- search (by name or email)
- role

**Cars:**

- brand (text search)
- type (exact match)
- status (exact match)
- min_price
- max_price
- year

### Filter Combination

Filters dapat dikombinasikan:

```
GET /admin/cars?page=1&brand=Toyota&type=SUV&status=available&min_price=300000&max_price=500000
```

---

## Example Requests & Responses

### Register

```bash
curl -X POST http://localhost/sewacar/public/index.php?route=register \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "name=John&email=john@example.com&password=pass&confirm_password=pass"
```

### Login & Browse Cars

```bash
curl -X POST http://localhost/sewacar/public/index.php?route=login \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "email=user@sewacar.com&password=password123"

curl http://localhost/sewacar/public/index.php?route=user/cars?page=1
```

---

## Changelog

### v1.0.0 (2024-01-06)

- Initial release
- CRUD operations
- Search, filter, pagination
- Role-based access control
- Session authentication

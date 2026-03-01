# 🛒 Laravel Shop API

Production-ready REST API built with Laravel.

A secure backend system implementing authentication, role-based access control, product management, and transactional order processing.

------------------------------------------------------------

🚀 FEATURES

- Authentication with Laravel Sanctum
- Role-based access (Admin / User)
- Product Management
  - Public product listing
  - Admin CRUD operations
- Order System
  - Create orders with multiple items
  - Transactional stock locking
  - Prevent overselling
- Pagination & Search
- Consistent JSON API response structure
- Thunder Client Collection support

------------------------------------------------------------

🧠 TECHNICAL HIGHLIGHTS

- Laravel 11
- MySQL
- Sanctum Token Authentication
- Middleware (Admin-only access)
- Policies
- Database Transactions
- Row-level locking (lockForUpdate)
- Clean controller structure
- Reusable API response helper

------------------------------------------------------------

🔑 DEMO CREDENTIALS

Admin Account:
Email: admin@example.com
Password: Admin12345

------------------------------------------------------------

⚙️ INSTALLATION

1. composer install
2. cp .env.example .env
3. php artisan key:generate
4. php artisan migrate:fresh --seed
5. php artisan serve

------------------------------------------------------------

📡 API ENDPOINTS

AUTH
POST   /api/auth/register
POST   /api/auth/login
POST   /api/auth/logout

PRODUCTS
GET    /api/products
GET    /api/products/{id}
POST   /api/products        (Admin only)
PUT    /api/products/{id}   (Admin only)
DELETE /api/products/{id}   (Admin only)

ORDERS
GET    /api/orders
POST   /api/orders
GET    /api/orders/{id}

------------------------------------------------------------

📌 ABOUT THIS PROJECT

This project demonstrates backend architecture for a small e-commerce workflow.
It focuses on security, scalability, and clean code structure.

Designed for portfolio and client demonstration purposes.
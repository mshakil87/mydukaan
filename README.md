# 🛍️ Laravel 12 E-Commerce Store

This is a modern **Laravel 12-based eCommerce platform** migrated from an old **CodeIgniter 3** project.  
The system is divided into three subdomains:

- **Frontend:** Customer-facing website (`shop.yourdomain.com`)
- **Admin Panel:** Admin and staff dashboard (`admin.yourdomain.com`)
- **API:** Backend services for mobile and SPA clients (`api.yourdomain.com`)

It supports **products with variants**, **nested categories**, and a **role-based access control system** (Admin, Operator, Reporter, Sales, Customer).

---

## 🚀 Features

- Modular **domain-based architecture** (`Admin`, `Frontend`, `API`)
- Centralized **authentication system** using Laravel **Passport**
- **Role & Permission** system using custom middleware
- **Nested categories** with unlimited parent-child hierarchy
- **Products with variants and attributes**
- **Customers** can manage profile and order history
- **Admin panel** for managing products, categories, users, and orders
- **RESTful APIs** for mobile and SPA clients
- Follows **SOLID** and **Laravel best practices**

---

## 🧱 Project Structure

app/
├── Domains/
│   ├── Admin/
│   │   ├── Controllers/
│   │   ├── Requests/
│   │   ├── Resources/
│   │   └── routes.php
│   ├── Api/
│   │   ├── Controllers/
│   │   ├── Requests/
│   │   ├── Resources/
│   │   └── routes.php
│   └── Frontend/
│       ├── Controllers/
│       ├── Requests/
│       ├── Resources/
│       └── routes.php
├── Models/
│   ├── User.php
│   ├── Role.php
│   ├── Category.php
│   ├── Product.php
│   └── ProductVariant.php
└── Providers/
    └── DomainServiceProvider.php

---

## ⚙️ Installation

### 1️⃣ Clone the Repository
git clone https://github.com/yourusername/laravel-ecommerce.git
cd laravel-ecommerce

### 2️⃣ Install Dependencies
composer install
npm install && npm run dev

### 3️⃣ Create Environment File
cp .env.example .env

Update `.env` with your local configuration:
APP_NAME="Laravel ECommerce"
APP_URL=http://shop.localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce
DB_USERNAME=root
DB_PASSWORD=

# Subdomain configuration
FRONTEND_DOMAIN=shop.localhost
ADMIN_DOMAIN=admin.localhost
API_DOMAIN=api.localhost

### 4️⃣ Generate Application Key
php artisan key:generate

### 5️⃣ Run Migrations and Seeders
php artisan migrate --seed

### 6️⃣ Install Passport for API Authentication
php artisan passport:install

---

## 🔑 Default Roles

| Role     | Description                     |
|-----------|----------------------------------|
| Admin     | Full access to all modules       |
| Operator  | Can manage products/orders only  |
| Reporter  | Can view reports and exports     |
| Sales     | Can handle sales transactions    |
| Customer  | Regular user with own dashboard  |

---

## 🌐 Subdomain Setup (Localhost)

Edit your hosts file:

127.0.0.1   shop.localhost
127.0.0.1   admin.localhost
127.0.0.1   api.localhost

Configure web server (Valet, Laragon, or Apache vhosts) to point all subdomains to the project's public/ directory.

---

## 🧭 Routes

| Domain     | File Path                            | Middleware          |
|-------------|--------------------------------------|---------------------|
| Frontend    | app/Domains/Frontend/routes.php      | web                 |
| Admin       | app/Domains/Admin/routes.php         | web, role:admin     |
| API         | app/Domains/Api/routes.php           | api, auth:api       |

---

## 🔒 Authentication Logic

- Single AuthController handles both API and web requests.
- It detects request type using:
  if ($request->expectsJson()) {
      return response()->json([...]);
  } else {
      return redirect()->back()->withErrors([...]);
  }
- Passport provides OAuth2 tokens for API requests.
- Web users are authenticated using sessions.

---

## 🧰 Common Artisan Commands

| Command | Description |
|----------|-------------|
| php artisan serve | Run Laravel development server |
| php artisan migrate:fresh --seed | Reset and seed database |
| php artisan passport:install | Generate Passport keys |
| php artisan route:list | List all routes |
| php artisan config:cache | Cache configuration |

---

## 🧑‍💻 Development Guidelines

- Use Repositories for business logic.
- Follow PSR-12 coding standards.
- Use Form Requests for validation.
- Use Resource Collections for API responses.
- Maintain modular separation between domains.

---

## 🧪 Testing

php artisan test

---

## 📦 Deployment

php artisan migrate --force
php artisan passport:keys
php artisan optimize

Ensure subdomains are configured in DNS and web server.

---

## 🧑‍🏫 Author

**Mobeen Shakil**
Lead Software Engineer  
Expert in Laravel, PHP, Node.js, Java, and Server Management.

---

## 🧾 License

MIT License

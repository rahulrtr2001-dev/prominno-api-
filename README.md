# Prominno API

Prominno API is a Laravel-based REST API developed as part of a technical interview task.
It provides role-based authentication for Admin and Seller, product management with multiple brands,
and PDF generation functionality.

---

## 🛠 Tech Stack
- PHP 8+
- Laravel 10+
- MySQL
- Laravel Sanctum
- DOMPDF

---

## 📂 Features

### 👨‍💼 Admin
- Admin Login (Token Based)
- Create Seller
- Seller Listing with Pagination

### 🧑‍💻 Seller
- Seller Login
- Add Product with Multiple Brands
- Seller Product Listing
- View Product PDF
- Delete Own Product

---

## 🔐 Authentication
Token-based authentication using Laravel Sanctum.

---

## ⚙️ Installation

```bash
git clone https://github.com/your-username/prominno-api.git
cd prominno-api
composer install
cp .env.example .env
php artisan key:generate

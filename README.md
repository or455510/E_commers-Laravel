# E-Commerce Store (Laravel)

A full e-commerce application built with Laravel 9. It covers the complete
shopping flow: browsing products by category, product details with photo
galleries and reviews, a cart, checkout with orders, and role-based
administration.

## Features

- Product catalog with categories and multiple product photos
- Product reviews and ratings
- Shopping cart and checkout
- Orders with line-item order details
- QR code generation (simple-qrcode)
- Role-based access control with a custom `CheckRole` middleware
- Authentication scaffolding (Laravel UI)

## Tech Stack

- Laravel 9, PHP 8
- MySQL with Eloquent ORM
- Blade templates, Laravel UI (Bootstrap auth)
- simplesoftwareio/simple-qrcode

## Getting Started

```bash
composer install
cp .env.example .env
php artisan key:generate
# set DB_DATABASE, DB_USERNAME, DB_PASSWORD in .env
php artisan migrate --seed
php artisan serve
```

## Main Models

`product`, `categories`, `product_photo`, `card` (cart), `Order`,
`OrderDetels`, `Review`, `User`

# FashionStore - Clothing E-commerce Website

A modern, full-featured clothing e-commerce website built with Core PHP and MySQL.

## Features

### Customer Side
- Modern home page with hero banner, featured products, and categories
- Product listing with search and filters
- Product detail pages with image gallery, size/color selection
- Shopping cart with session-based storage
- Checkout system with order placement
- User authentication (register/login)
- User dashboard with order history

### Admin Panel
- Dashboard with analytics (total users, products, orders, revenue)
- Category management (add/edit/delete)
- Product management (add/edit/delete with image upload)
- Order management (view/update status)
- User management (view/delete)

## Installation

1. **Import the Database**
   - Open phpMyAdmin or MySQL command line
   - Create a new database named `clothing_store`
   - Import the `database.sql` file

2. **Configure Database Connection**
   - Edit `includes/config.php` if needed
   - Default credentials: `localhost`, `root`, `''` (empty password)

3. **Upload Files**
   - Upload all files to your web server 
   - The project should be accessible at `http://localhost/shopping`

4. **Add Sample Products**
   - Visit `http://localhost/shopping/add-sample-products.php` to add sample products

## Login Credentials

### Admin
- URL: `http://localhost/shopping/admin/login.php`
- Email: `admin@clothingstore.com`
- Password: `admin123`

### Demo User
- You can register a new account through the registration page

## Project Structure

```
clothing-store/
├── admin/              # Admin panel files
│   ├── dashboard.php
│   ├── products.php
│   ├── orders.php
│   ├── categories.php
│   ├── users.php
│   └── login.php
├── ajax/               # AJAX handlers
├── assets/
│   ├── css/           # Stylesheets
│   └── js/            # JavaScript files
├── includes/          # PHP includes
│   ├── config.php
│   ├── db.php
│   ├── auth.php
│   ├── header.php
│   └── footer.php
├── uploads/           # Uploaded images
├── index.php          # Home page
├── products.php       # Product listing
├── product-details.php
├── cart.php
├── checkout.php
├── login.php
├── register.php
└── database.sql       # Database schema
```

## Technology Stack

- **Backend**: Core PHP 8+, MySQL, PDO
- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5, Font Awesome
- **Security**: PDO prepared statements, password hashing, XSS protection


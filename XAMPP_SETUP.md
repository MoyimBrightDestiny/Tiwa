# FixIt Depot - XAMPP Setup Instructions

This guide will help you set up FixIt Depot on XAMPP for local testing and development.

## Requirements

- XAMPP with PHP 8.0+ and MySQL
- Web browser

## Installation Steps

### 1. Install XAMPP
- Download and install XAMPP from https://www.apachefriends.org/
- Start Apache and MySQL services from the XAMPP Control Panel

### 2. Copy Project Files
- Copy the entire `spare-parts` folder to your XAMPP htdocs directory:
  ```
  /xampp/htdocs/spare-parts/
  ```

### 3. Create Database
- Open phpMyAdmin by visiting http://localhost/phpmyadmin in your browser
- Create a new database called `fixit_depot`
- Click on the database and go to the "Import" tab
- Select and import the `database.sql` file from the project root

### 4. Configure Database Connection
- For local XAMPP, the defaults in `config.php` will work:
  ```php
  $DB_HOST = 'localhost';
  $DB_NAME = 'fixit_depot';
  $DB_USER = 'root';
  $DB_PASS = '';  // Leave empty for default XAMPP MySQL
  ```
- For production, you should set environment variables instead of editing the file directly:
  - `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`
  - `APP_ENV=production`, `APP_DEBUG=0`

### 5. Test the Installation
- Visit http://localhost/spare-parts/ in your browser
- You should see the FixIt Depot homepage

## Default Admin Login
- Email: `simen@fixitdepot.local`
- Password: `simen237`

The admin account is pre-configured in the database with these credentials. For production use, consider:
1. Changing the password after initial setup
2. Using a more complex password
3. Enabling additional security measures

## Testing the Website

### Public Features to Test:
1. **Homepage** - Hero section, featured products, testimonials
2. **Products** - Browse all products, filter by category
3. **Product Details** - View individual product pages
4. **Registration/Login** - Create customer accounts
5. **Cart & Checkout** - Add items, review cart, place orders
6. **Contact Form** - Submit messages (stored in database)
7. **Static Pages** - About, Services, Shipping, Warranty

### Admin Features to Test:
1. **Login** - Access admin dashboard at `/admin/`
2. **Dashboard** - View metrics and recent orders
3. **Products** - Add, edit, delete products with images and discounts
4. **Categories** - Manage product categories
5. **Orders** - View and update order status
6. **Customers** - See customer list and purchase history
7. **Messages** - View contact form submissions

## Features Included

✅ **Responsive Design** - Works on desktop, tablet, and mobile
✅ **Smooth Animations** - Entry animations and hover effects
✅ **Complete CRUD** - Full admin management system
✅ **Shopping Cart** - Session-based cart with checkout
✅ **User Authentication** - Separate admin and customer roles
✅ **Product Management** - Categories, discounts, stock tracking
✅ **Order Management** - Full order lifecycle tracking
✅ **Contact System** - Customer messages stored in database
✅ **Online Images** - Uses real stock images from Pexels
✅ **Professional UI** - Dark theme with modern styling

## Database Structure

The system includes these main tables:
- `users` - Customers and admin accounts
- `products` - Product catalog with categories and pricing
- `categories` - Product organization
- `orders` & `order_items` - Order management
- `testimonials` - Customer reviews
- `posts` - Blog/news articles
- `contact_messages` - Contact form submissions

## Troubleshooting

**Database Connection Error**:
- Ensure MySQL is running in XAMPP
- Check database name and credentials in `config.php`

**Permission Issues**:
- Make sure XAMPP has read/write permissions to the project folder

**Missing Features**:
- All requested pages and functionality are implemented
- Check the admin panel for full CRUD operations

**Default Password for Admin**:
- The seeded admin password hash corresponds to "admin123"
- Or register a new admin account and change the role in the database

---

**FixIt Depot** is now ready for testing! The website includes all requested features with a complete admin dashboard for managing products, orders, customers, and more.
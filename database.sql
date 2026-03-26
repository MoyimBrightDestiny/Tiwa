
-- Spare parts database schema for FixIt Depot
-- Make sure you SELECT / create a database in phpMyAdmin first,
-- then import this file into that database.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Drop existing tables in correct dependency order
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS testimonials;
DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS users;

-- Users table (customers + admins)
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','customer') NOT NULL DEFAULT 'customer',
  phone VARCHAR(30),
  address TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Categories
CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Products
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NULL,
  name VARCHAR(150) NOT NULL,
  sku VARCHAR(100) UNIQUE,
  description TEXT,
  price DECIMAL(10,2) NOT NULL,
  discount_percent INT DEFAULT 0,
  stock INT DEFAULT 0,
  image_url VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  CONSTRAINT fk_products_category
    FOREIGN KEY (category_id) REFERENCES categories(id)
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Orders
CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total_amount DECIMAL(10,2) NOT NULL,
  payment_status ENUM('pending','paid','failed','refunded') DEFAULT 'pending',
  payment_method VARCHAR(50) DEFAULT NULL,
  payment_reference VARCHAR(100) DEFAULT NULL,
  shipping_cost DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  grand_total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  status ENUM('pending','processing','shipped','completed','cancelled') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  shipping_address TEXT,
  CONSTRAINT fk_orders_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Order items
CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  discount_percent INT DEFAULT 0,
  CONSTRAINT fk_order_items_order
    FOREIGN KEY (order_id) REFERENCES orders(id)
    ON DELETE CASCADE,
  CONSTRAINT fk_order_items_product
    FOREIGN KEY (product_id) REFERENCES products(id)
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Testimonials
CREATE TABLE IF NOT EXISTS testimonials (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(100) NOT NULL,
  content TEXT NOT NULL,
  rating TINYINT DEFAULT 5,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Blog posts
CREATE TABLE IF NOT EXISTS posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  slug VARCHAR(200) NOT NULL UNIQUE,
  excerpt TEXT,
  content TEXT,
  image_url VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Contact messages
CREATE TABLE IF NOT EXISTS contact_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  subject VARCHAR(200),
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;

-- Basic seed data
-- Admin user: simen / simen
INSERT INTO users (name, email, password_hash, role)
VALUES ('Simen', 'simen@gmail.com', '$2y$10$VXzo.3r2qEm370vg0Z5Tte36Dcmtq1ndgluuHrni5aMhX1US5NtGi', 'admin')
ON DUPLICATE KEY UPDATE email = email;

INSERT INTO categories (name, description) VALUES
('Engine Parts', 'High quality engine components'),
('Brakes', 'Brake pads, discs, and accessories'),
('Suspension', 'Suspension and steering parts'),
('Electrical', 'Electrical components and wiring'),
('Filters', 'Air, oil, and fuel filters')
ON DUPLICATE KEY UPDATE name = name;

INSERT INTO products (category_id, name, sku, description, price, discount_percent, stock, image_url) VALUES
(1, 'Spark Plug Set', 'SP-1001', 'Premium spark plug set for improved performance.', 49.99, 10, 50, 'https://images.pexels.com/photos/158391/auto-car-engine-spark-plug-158391.jpeg'),
(2, 'Brake Pad Kit', 'BR-2001', 'Ceramic brake pads for reduced noise and dust.', 89.50, 0, 40, 'https://images.pexels.com/photos/163815/brake-disc-brake-pad-brake-163815.jpeg'),
(3, 'Shock Absorber', 'SU-3001', 'Durable shock absorber for smooth rides.', 120.00, 15, 25, 'https://images.pexels.com/photos/162553/spring-auto-vehicle-automobile-162553.jpeg'),
(1, 'Oil Filter', 'OF-2001', 'High-quality oil filter for engine protection.', 15.99, 5, 100, 'https://images.pexels.com/photos/2244746/pexels-photo-2244746.jpeg'),
(4, 'Alternator', 'AL-3001', 'Reliable alternator for consistent power generation.', 189.99, 0, 20, 'https://images.pexels.com/photos/2244746/pexels-photo-2244746.jpeg'),
(5, 'Air Filter', 'AF-1001', 'Clean air filter for optimal engine performance.', 24.99, 20, 75, 'https://images.pexels.com/photos/2244746/pexels-photo-2244746.jpeg')
ON DUPLICATE KEY UPDATE name = name;

-- Sample testimonials
INSERT INTO testimonials (customer_name, content, rating) VALUES
('Sarah Johnson', 'Great service, fast shipping, and quality parts. My go-to store now.', 5),
('Mike Rodriguez', 'Found exactly what I needed for my BMW. Excellent customer support.', 5),
('Jennifer Chen', 'Professional service and competitive prices. Highly recommend FixIt Depot.', 4)
ON DUPLICATE KEY UPDATE customer_name = customer_name;

-- Sample blog posts
INSERT INTO posts (title, slug, excerpt, content, image_url) VALUES
('Winter Car Maintenance Tips', 'winter-car-maintenance-tips', 'Essential tips to keep your car running smoothly during winter months.', 'Winter can be tough on your vehicle. Here are essential maintenance tips to ensure your car performs well in cold weather...', 'https://images.pexels.com/photos/1409999/pexels-photo-1409999.jpeg'),
('How to Choose the Right Brake Pads', 'how-to-choose-brake-pads', 'A comprehensive guide to selecting the perfect brake pads for your vehicle.', 'Brake pads are crucial for your safety. This guide will help you understand the different types and how to choose...', 'https://images.pexels.com/photos/163815/brake-disc-brake-pad-brake-163815.jpeg'),
('Signs Your Spark Plugs Need Replacement', 'spark-plugs-replacement-signs', 'Learn the warning signs that indicate your spark plugs need to be replaced.', 'Spark plugs play a vital role in your engine performance. Here are the key signs to watch for...', 'https://images.pexels.com/photos/158391/auto-car-engine-spark-plug-158391.jpeg')
ON DUPLICATE KEY UPDATE title = title;

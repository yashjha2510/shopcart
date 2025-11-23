CREATE DATABASE IF NOT EXISTS shopcart_db;
USE shopcart_db;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  business_name VARCHAR(150) DEFAULT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  mobile VARCHAR(20) DEFAULT NULL,
  age INT DEFAULT NULL,
  is_business TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  price INT NOT NULL
);

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  price INT NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- sample users (passwords are plain text for ease; change to password_hash in production)
INSERT INTO users (name, business_name, email, password, mobile, age, is_business)
VALUES
('Test User', NULL, 'user@example.com', 'password123', '9999999999', 21, 0),
('Business Owner', 'Bhairant Gajak', 'biz@example.com', 'bizpass', '8888888888', 30, 1);

-- products mapped to Java code items
INSERT INTO products (name, price) VALUES
('Puma Sneaker V2', 3499),
('Mens Dryflex', 2999),
('One8x Puma', 5999),
('US Polo T-shirt', 999),
('Shoes', 2000),
('Shirt', 1499),
('Mens Watch', 2000),
('Mens Solid Jacket', 2239),
('Casual T-shirt', 799);

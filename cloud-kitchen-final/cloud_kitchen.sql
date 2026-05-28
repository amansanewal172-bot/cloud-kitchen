-- Cloud Kitchen Database Schema
-- Import this file in phpMyAdmin or run: mysql -u root cloud_kitchen < cloud_kitchen.sql

CREATE DATABASE IF NOT EXISTS cloud_kitchen;
USE cloud_kitchen;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(100) NOT NULL,
    email    VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT NOW()
);

-- Foods table
CREATE TABLE IF NOT EXISTS foods (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    price INT NOT NULL,
    image VARCHAR(255) NOT NULL
);

-- Orders table (with user_id + status)
CREATE TABLE IF NOT EXISTS orders (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    user_id       INT DEFAULT NULL,
    food_name     VARCHAR(150) NOT NULL,
    price         INT NOT NULL,
    quantity      INT NOT NULL,
    total         INT NOT NULL,
    order_date    DATETIME DEFAULT NOW(),
    customer_name VARCHAR(100),
    phone         VARCHAR(20),
    address       TEXT,
    status        ENUM('Pending','Preparing','Out for Delivery','Delivered') DEFAULT 'Pending',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Sample food data
INSERT INTO foods (title, price, image) VALUES
('Burger',      149, 'burger.jpg'),
('Pizza',       299, 'pizza.jpg'),
('Pasta',       199, 'pasta.jpg'),
('Sandwich',    129, 'sandwich.jpg'),
('Soft Drink',   49, 'softdrink.jpg'),
('Shakes',       99, 'shakes.jpg'),
('Cake',        179, 'cake.jpg'),
('Chow Mein',   159, 'chowin.jpg');

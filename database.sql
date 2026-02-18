-- Database Schema for PHP E-Commerce Kayak Shop

-- Create database
CREATE DATABASE IF NOT EXISTS php_exam_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE php_exam_db;

-- User Table
CREATE TABLE IF NOT EXISTS User (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    balance DECIMAL(10, 2) DEFAULT 1000.00,
    profile_picture VARCHAR(255),
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Article Table
CREATE TABLE IF NOT EXISTS Article (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    publication_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    author_id INT NOT NULL,
    image_url VARCHAR(255),
    FOREIGN KEY (author_id) REFERENCES User(id) ON DELETE CASCADE
);

-- Stock Table
CREATE TABLE IF NOT EXISTS Stock (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT UNIQUE NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    FOREIGN KEY (article_id) REFERENCES Article(id) ON DELETE CASCADE
);

-- Cart Table
CREATE TABLE IF NOT EXISTS Cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    article_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES User(id) ON DELETE CASCADE,
    FOREIGN KEY (article_id) REFERENCES Article(id) ON DELETE CASCADE
);

-- Invoice Table
CREATE TABLE IF NOT EXISTS Invoice (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    amount DECIMAL(10, 2) NOT NULL,
    billing_address VARCHAR(255) NOT NULL,
    billing_city VARCHAR(100) NOT NULL,
    billing_zip VARCHAR(20) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES User(id) ON DELETE CASCADE
);

-- Dummy Admin User (password: admin123)
INSERT IGNORE INTO User (username, password, email, role, balance) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@kayakshop.fr', 'admin', 5000);

-- Sample Kayak Products
INSERT IGNORE INTO Article (name, description, price, author_id, image_url) VALUES
('Kayak Explorer Jaune', 'Kayak de randonnée stable et confortable, parfait pour les débutants. Capacité 120kg, longueur 3.2m.', 599.00, 1, '/php_exam/assets/img/kayak-yellow.png'),
('Kayak Sport Orange', 'Kayak de mer performant pour les pagayeurs expérimentés. Design hydrodynamique, longueur 4.5m.', 899.00, 1, '/php_exam/assets/img/kayak-orange.png'),
('Kayak Adventure Rouge', 'Kayak polyvalent pour rivières et lacs. Très maniable, idéal pour les sorties en famille. Longueur 3.8m.', 749.00, 1, '/php_exam/assets/img/kayak-red.png');

-- Stock for sample products
INSERT IGNORE INTO Stock (article_id, quantity) VALUES
(1, 5),
(2, 3),
(3, 7);

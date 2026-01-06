-- =============================================
-- Library Management System Database
-- Created: 2026
-- =============================================

-- 1️⃣ Create Database
DROP DATABASE IF EXISTS library_system;
CREATE DATABASE library_system;
USE library_system;

-- 2️⃣ Users Table (Admin, Librarian, Member)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','librarian','member') NOT NULL DEFAULT 'member',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3️⃣ Books Table
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    year YEAR NOT NULL,
    cover VARCHAR(255) DEFAULT 'default.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4️⃣ Borrowed Books Table
CREATE TABLE borrowed_books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    borrow_date DATE NOT NULL,
    return_date DATE DEFAULT NULL,
    due_date DATE NOT NULL,
    status ENUM('borrowed','returned') DEFAULT 'borrowed',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

-- 5️⃣ Reservations Table
CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    reserved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending','collected','cancelled') DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

-- 6️⃣ Fines Table
CREATE TABLE fines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    borrowed_book_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('unpaid','paid') DEFAULT 'unpaid',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (borrowed_book_id) REFERENCES borrowed_books(id) ON DELETE CASCADE
);

-- 7️⃣ Optional: Categories Table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

-- 8️⃣ Insert Default Admin Account
-- Password: admin123 (hashed)
-- To generate a hash, use PHP: password_hash("admin123", PASSWORD_DEFAULT)
INSERT INTO users (name,email,password,role) VALUES
('Admin User', 'admin@example.com', '$2y$10$K6/YmFJUQmhv.jW8V/U9vO0wIyjYFXFGJ3IGp.1yb0Eo5b5pOi9IG', 'admin');

-- 9️⃣ Optional Sample Books
INSERT INTO books (title, author, category, year, cover) VALUES
('The Great Gatsby', 'F. Scott Fitzgerald', 'Fiction', 1925, 'default.jpg'),
('1984', 'George Orwell', 'Dystopian', 1949, 'default.jpg'),
('To Kill a Mockingbird', 'Harper Lee', 'Classic', 1960, 'default.jpg');

-- 10️⃣ Optional Categories
INSERT INTO categories (name) VALUES
('Fiction'),
('Dystopian'),
('Classic'),
('Science'),
('Biography');


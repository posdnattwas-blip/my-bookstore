CREATE DATABASE IF NOT EXISTS bookhub_db;
USE bookhub_db;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(255) NOT NULL,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Books Table
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    stock INT DEFAULT 1,
    icon VARCHAR(100) DEFAULT 'fa-book',
    image LONGTEXT DEFAULT NULL,
    description TEXT,
    owner_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Transactions Table
CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (book_id) REFERENCES books(id)
);

-- Borrowing Table
CREATE TABLE IF NOT EXISTS borrows (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    borrow_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    return_date TIMESTAMP NULL,
    status ENUM('borrowed', 'returned', 'overdue') DEFAULT 'borrowed',
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (book_id) REFERENCES books(id)
);

-- Seed Initial Admin
INSERT IGNORE INTO users (fullname, username, password, role) 
VALUES ('System Administrator', 'root', 'root123', 'admin');

-- Seed Sample Books
INSERT IGNORE INTO books (title, author, category, price, stock, icon, description) 
VALUES 
('The Cosmic Frontier', 'Dr. Aris Thorne', 'science', 29.99, 15, 'fa-rocket', 'Unlock the mysteries of the multiverse in this month\'s top-rated scientific epic.'),
('Midnight in Kyoto', 'Satoshi Nakamura', 'fiction', 15.50, 8, 'fa-book', 'A hauntingly beautiful tale of love and loss in the heart of Japan.'),
('The Lost Dynasty', 'Elena Rodriguez', 'history', 24.00, 3, 'fa-landmark', 'An epic journey through the rise and fall of a forgotten empire.'),
('Quantum Computing', 'Jane Doe', 'science', 45.00, 10, 'fa-atom', 'A comprehensive guide to quantum mechanics and computing.'),
('The Dragon\'s Breath', 'George R.R. Martin-esque', 'fantasy', 19.99, 5, 'fa-dragon', 'Epic fantasy novel with dragons and magic.');

-- Seed Sample Transactions (Mock Data)
INSERT INTO transactions (user_id, book_id, amount) 
SELECT u.id, b.id, b.price
FROM users u, books b
WHERE u.username = 'root' AND b.title = 'The Cosmic Frontier'
LIMIT 1;

-- Seed Sample Borrows (Mock Data)
INSERT INTO borrows (user_id, book_id, return_date, status)
SELECT u.id, b.id, DATE_ADD(NOW(), INTERVAL 14 DAY), 'borrowed'
FROM users u, books b
WHERE u.username = 'root' AND b.title = 'Midnight in Kyoto'
LIMIT 1;

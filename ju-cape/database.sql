-- =============================================
-- "Ju, Cape?" Cafe - Smart Order Management System
-- Database: db_jucape
-- =============================================

CREATE DATABASE IF NOT EXISTS db_jucape CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_jucape;

-- Table 1: users (authentication)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'staff') DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table 2: customers (main entity)
CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
);

-- Table 3: menu_items
CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category ENUM('Coffee', 'Non-Coffee', 'Pastry', 'Meal') NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    is_available TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table 4: orders (transaction table)
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    total_price DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    notes TEXT,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
);

-- =============================================
-- SEED DATA
-- =============================================

-- Default users (password: admin123 / staff123)
INSERT INTO users (username, password, full_name, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Cafe Admin', 'admin'),
('barista01', '$2y$10$TKh8H1.PETSj/bKKLMIyUuvP7gGKVZT9BxCiZp4.82/1lC3j3VEm', 'Juan dela Cruz', 'staff'),
('barista02', '$2y$10$TKh8H1.PETSj/bKKLMIyUuvP7gGKVZT9BxCiZp4.82/1lC3j3VEm', 'Maria Santos', 'staff');

-- Note: admin password = "password", staff password = "password"
-- To generate real hashes, run: php -r "echo password_hash('yourpassword', PASSWORD_DEFAULT);"

-- Menu items
INSERT INTO menu_items (name, category, price, description) VALUES
('Caramel Macchiato', 'Coffee', 145.00, 'Espresso with vanilla syrup and caramel drizzle'),
('Iced Americano', 'Coffee', 120.00, 'Cold espresso shots over ice'),
('Matcha Latte', 'Non-Coffee', 155.00, 'Premium matcha with steamed milk'),
('Strawberry Shake', 'Non-Coffee', 135.00, 'Blended fresh strawberries with cream'),
('Croissant', 'Pastry', 85.00, 'Buttery flaky French croissant'),
('Cheesecake Slice', 'Pastry', 120.00, 'Classic New York style cheesecake'),
('Club Sandwich', 'Meal', 185.00, 'Triple decker with chicken, bacon and egg'),
('Avocado Toast', 'Meal', 165.00, 'Sourdough with fresh avocado and toppings'),
('Spanish Latte', 'Coffee', 150.00, 'Espresso with condensed milk and steamed milk'),
('Chocolate Frappe', 'Non-Coffee', 145.00, 'Blended chocolate with whipped cream');

-- Sample customers
INSERT INTO customers (name, email, phone, created_by) VALUES
('Alice Reyes', 'alice@email.com', '09171234567', 1),
('Bob Tan', 'bob@email.com', '09189876543', 2),
('Carol Lim', 'carol@email.com', '09204561234', 1);

-- Sample orders
INSERT INTO orders (customer_id, menu_item_id, quantity, total_price, status, created_by) VALUES
(1, 1, 2, 290.00, 'completed', 2),
(1, 5, 1, 85.00, 'completed', 2),
(2, 3, 1, 155.00, 'pending', 1),
(3, 7, 2, 370.00, 'completed', 2),
(2, 9, 1, 150.00, 'cancelled', 1);

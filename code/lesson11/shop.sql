SET NAMES utf8mb4;
DROP DATABASE IF EXISTS shop;
CREATE DATABASE shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop;

CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    name VARCHAR(150) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    CONSTRAINT chk_price CHECK (price >= 0),
    CONSTRAINT fk_product_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE RESTRICT
);

CREATE TABLE customers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE
);

CREATE TABLE orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    ordered_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_order_customer
        FOREIGN KEY (customer_id) REFERENCES customers(id)
);

CREATE TABLE order_items (
    order_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (order_id, product_id),
    CONSTRAINT fk_item_order FOREIGN KEY (order_id)
        REFERENCES orders(id) ON DELETE CASCADE,
    CONSTRAINT fk_item_product FOREIGN KEY (product_id)
        REFERENCES products(id)
);

INSERT INTO categories (name) VALUES
    ('គ្រឿងបន្ថែម'), ('អេក្រង់'), ('បណ្តាញ');

INSERT INTO products (category_id, name, price, stock) VALUES
    (1, 'Keyboard', 15.00, 10),
    (1, 'Mouse', 8.50, 25),
    (2, 'Monitor 24"', 120.00, 4),
    (2, 'Monitor 27"', 185.00, 0);

INSERT INTO customers (name, email) VALUES
    ('សុខា', 'sokha@example.com'),
    ('ដារ៉ា', 'dara@example.com'),
    ('បុប្ផា', 'bopha@example.com');

INSERT INTO orders (customer_id, ordered_at) VALUES
    (1, '2026-11-02 09:15:00'),
    (1, '2026-11-20 14:40:00'),
    (2, '2026-12-05 10:05:00');

INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
    (1, 1, 1, 15.00),
    (1, 2, 2, 8.50),
    (2, 3, 1, 120.00),
    (3, 2, 1, 8.50);

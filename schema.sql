CREATE DATABASE IF NOT EXISTS gadget_inventory;
USE gadget_inventory;

CREATE TABLE IF NOT EXISTS gadgets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    brand VARCHAR(50) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO gadgets (name, brand, category, price, stock) VALUES
('iPhone 15 Pro', 'Apple', 'Smartphone', 999.00, 25),
('Galaxy S24 Ultra', 'Samsung', 'Smartphone', 1299.99, 15),
('MacBook Air M3', 'Apple', 'Laptop', 1099.00, 10),
('WH-1000XM5', 'Sony', 'Audio', 348.00, 40);
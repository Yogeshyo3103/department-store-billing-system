CREATE DATABASE department_store;
use department_store;
CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    phone VARCHAR(15),
    address TEXT
);
CREATE TABLE PRODUCTS (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100),
    price DECIMAL(10,2),
    gst INT,
    stock INT
);
CREATE TABLE bills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bill_no VARCHAR(30),
    customer_name VARCHAR(100),
    total DECIMAL(10,2),
    gst_amount DECIMAL(10,2),
    discount DECIMAL(10,2),
    final_amount DECIMAL(10,2),
    bill_date DATETIME DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE bill_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bill_no VARCHAR(30),
    product_name VARCHAR(100),
    qty INT,
    price DECIMAL(10,2),
    total DECIMAL(10,2)
);


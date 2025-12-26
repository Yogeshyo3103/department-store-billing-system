Department Store - PHP Billing System
Overview

This is a PHP and MySQL billing system for a department store.
It allows managing customers, products, billing, and viewing customer purchase history.

/department_store/
add_product.php # Add new products
billing.php # Create bills for customers
billing.sql # Database structure
customer_history.php # View purchase history of a customer
customer_manage.php # List and manage customers
db.php # Database connection
invoice.php # Generate printable invoices
save_bill.php # Save a single bill
save_bill_multi.php # Save multiple bills
stock_manage.php # Manage product stock

Database

Database connection is in db.php.

Import billing.sql into MySQL to create tables: customers, bills, products, etc.

How to Run

Install XAMPP and start Apache and MySQL.

Place the project folder department_store in C:\xampp\htdocs\.

Import billing.sql into MySQL using phpMyAdmin.

Open a browser and go to:

http://localhost/department_store/customer_manage.php

From here, you can add customers, create bills, and view purchase history.

Back Button Fix

In customer_history.php, the back button should link to customer_manage.php.

<a href="customer_manage.php">← Back to Customers</a>

This ensures the button works and does not show "Not Found".

Notes

All PHP files must be in the same folder (department_store) to avoid path issues.

Google Font Poppins is included for styling.

Click "View Invoice" in customer history to see invoices.

Troubleshooting

404 Not Found - Check that file names are correct in links and in the folder.

Make sure XAMPP is running and project is in htdocs.

If database connection fails, check db.php for correct MySQL username/password.
Username root is default for XAMPP.

Password is empty "".

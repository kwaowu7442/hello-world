Hello World, by Kwadwo Owusu
# SDC310L Retail Ordering & Inventory System

PHP web application for the SDC310L course project, by Kwadwo Owusu.

## Week 2: Database and Application Framework
- `database/inventory_db.sql`: MySQL database (products, customers, orders, order_items, restock_orders) with sample data
- `index.php`, `products.php`, `customers.php`, `orders.php`, `reports.php`: page framework
- `includes/`: shared header, footer and database config
- `css/style.css`: site styling

## Week 3: Database Support & CRUD Operations
- Connected the PHP application to the MySQL database (`includes/` database configuration)
- Implemented product management (`products.php`) to add and list products with input validation (rejecting invalid inputs such as negative quantities)
- Added low-stock visual highlighting for products at or below their reorder level

## Week 4: MVC Re-Architecture & Order Processing
- Refactored the application into a Model-View-Controller (MVC) structure (`models/`, `controllers/`, and `views/`)
- Implemented order placement (`orders.php`) with stock reduction and validation against missing products or zero-stock items

## Week 5: Finalization, Reporting & Testing
- Implemented sales/order and low-inventory reporting (`reports.php`)
- Added automatic restock order generation (`restock_orders`) when product inventory falls below reorder thresholds
- Completed end-to-end functional and edge-case testing across all modules

## Project Summary
The **SDC310L Retail Ordering & Inventory System** is a PHP and MySQL web application designed to manage retail inventory, customer records, order processing, and automated restocking. Built incrementally across five weeks—evolving from a procedural page framework into a structured MVC architecture—the system enforces inventory validation during order placement, visually flags and reports low-stock items, and automatically triggers restock orders to maintain stock levels.

-- =====================================================
-- Coffee Shop Database
-- Maison Du Café
-- Final Merged & Fixed SQL Script
-- =====================================================

CREATE DATABASE IF NOT EXISTS coffee_shop_db;
USE coffee_shop_db;

-- =====================================================
-- Users Table
-- =====================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    role ENUM('member', 'admin') DEFAULT 'member',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- Products Table
-- =====================================================
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category VARCHAR(50) NOT NULL,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- Transactions Table
-- =====================================================
CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_id VARCHAR(50) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    tax DECIMAL(10, 2) NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    payment_details TEXT,
    status VARCHAR(20) DEFAULT 'completed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_transactions_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
);

-- =====================================================
-- Transaction Items Table
-- =====================================================
CREATE TABLE IF NOT EXISTS transaction_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(100) NOT NULL,
    product_description TEXT,
    product_price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL,
    CONSTRAINT fk_items_transaction
        FOREIGN KEY (transaction_id) REFERENCES transactions(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_items_product
        FOREIGN KEY (product_id) REFERENCES products(id)
);

-- =====================================================
-- Default Admin User
-- (Plain text password – OK for lab/demo)
-- =====================================================
INSERT INTO users (full_name, email, password, role)
VALUES ('Administrator', 'admin@coffeeshop.com', 'Admin@123', 'admin')
ON DUPLICATE KEY UPDATE email = email;

-- =====================================================
-- Default Products
-- =====================================================
INSERT INTO products (name, description, price, category, image) VALUES
('Espresso Shot', 'A concentrated coffee beverage...', 3.50, 'Hot Coffee', 'https://www.javapresse.com/cdn/shop/articles/single_vs_double_espresso_29e34a2a-7623-417f-a000-a69fc2e89edb.jpg?v=1565203448'),
('Cappuccino', 'A classic Italian coffee drink...', 4.50, 'Hot Coffee', 'https://www.javapresse.com/cdn/shop/articles/javapresse_490.webp?v=1727363816&width=780'),
('Caramel Latte', 'Espresso with steamed milk and caramel', 5.25, 'Hot Coffee', 'https://www.forkinthekitchen.com/wp-content/uploads/2022/06/220518.homemade.caramel.latte-6630.jpg'),
('Iced Americano', 'Espresso with cold water and ice', 4.00, 'Iced Coffee', 'https://images.ctfassets.net/v601h1fyjgba/1vlXSpBbgUo9yLzh71tnOT/a1afdbe54a383d064576b5e628035f04/Iced_Americano.jpg'),
('Cold Brew', 'Slow-steeped smooth coffee', 4.75, 'Iced Coffee', 'https://www.seriouseats.com/thmb/U-LNa28nrdRi_nRUjcJAjDgtd5g=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/IcedCoffee-9e66377b914346d9b166bf45d2065619.jpg'),
('Iced Vanilla Latte', 'Vanilla espresso iced latte', 5.50, 'Iced Coffee', 'https://www.helenacoffee.vn/wp-content/uploads/2023/12/Starbucks-Iced-Vanilla-Latte-recipe-1.jpg'),
('Strawberry Americano', 'Espresso with strawberry notes', 9.90, 'Iced Coffee', 'https://americanolivefarmer.com/cdn/shop/articles/Balsamic_Shrub_on_ice.jpg?v=1720761961&width=2356'),
('Matcha Latte', 'Matcha with milk', 10.90, 'Matcha', 'https://www.umami.recipes/api/image/recipes/8YJkL4JmvZySv0m6WivL/images/Hni7xQZHYfXw5iSCp53VGI?w=3840&q=75'),
('Matcha Strawberry Latte', 'Matcha with strawberry base', 14.90, 'Matcha', 'https://christieathome.com/wp-content/uploads/2020/05/strawberry-matcha-latte11.jpg'),
('Croissant', 'Buttery French pastry', 3.75, 'Pastries', 'https://baranbakery.com/wp-content/uploads/2024/07/Croissants-20-7-500x500.jpg'),
('Blueberry Muffin', 'Soft muffin with blueberries', 3.25, 'Pastries', 'https://bakerbynature.com/wp-content/uploads/2011/05/Blueberry-Muffins-1-of-1.jpg'),
('Chocolate Brownie', 'Rich chocolate brownie', 4.00, 'Pastries', 'https://chopnotch.com/wp-content/uploads/Triple-Chocolate-Brownies.jpg'),
('Coffee Mug', 'Maison Du Café ceramic mug', 12.99, 'Merchandise', 'https://50gram.com.my/wp-content/uploads/2023/02/Classy-Marbled-Ceramic-Coffee-Cup-1.jpg'),
('Coffee Beans (1kg)', 'Single-origin & blended beans', 15.99, 'Merchandise', 'https://solcoffeeroastery.com/wp-content/uploads/2022/03/SOL-EL-Salvador-Blend-768x768.jpg'),
('Travel Tumbler', 'Insulated stainless steel tumbler', 19.99, 'Merchandise', 'https://cdn.greenplantation.com/kinto/KINTOTravelTumbler350mL_0003_1024x1024.jpg')
ON DUPLICATE KEY UPDATE name = name;

-- =====================================================
-- END OF SCRIPT
-- =====================================================

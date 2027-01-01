-- =============================================================================
-- File: database/clothing_brand.sql
-- Project: Clothing Brand Management System
-- Shared Database Name: clothing_brand_db
-- Character Set: utf8mb4
-- =============================================================================

CREATE DATABASE IF NOT EXISTS clothing_brand_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE clothing_brand_db;

-- 1. USERS
CREATE TABLE IF NOT EXISTS users (
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('Admin','Manager','Staff','Customer') NOT NULL,
    account_status ENUM('Active','Inactive','Pending') DEFAULT 'Active',
    address TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_users_role (role),
    INDEX idx_users_status (account_status)
) ENGINE=InnoDB;

-- 2. CATEGORIES
CREATE TABLE IF NOT EXISTS categories (
    category_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT DEFAULT NULL,
    category_status ENUM('Active','Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. PRODUCTS
CREATE TABLE IF NOT EXISTS products (
    product_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(150) NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    description TEXT DEFAULT NULL,
    price DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(500) DEFAULT NULL,
    created_by INT UNSIGNED DEFAULT NULL,
    product_status ENUM('Active','Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_category FOREIGN KEY (category_id)
        REFERENCES categories(category_id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_products_creator FOREIGN KEY (created_by)
        REFERENCES users(user_id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CHECK (price >= 0),
    INDEX idx_products_category (category_id),
    INDEX idx_products_status (product_status)
) ENGINE=InnoDB;

-- 4. PRODUCT VARIANTS
CREATE TABLE IF NOT EXISTS product_variants (
    variant_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id INT UNSIGNED NOT NULL,
    sku VARCHAR(80) NOT NULL UNIQUE,
    size VARCHAR(20) NOT NULL DEFAULT 'Free Size',
    color VARCHAR(50) NOT NULL DEFAULT 'Default',
    stock_quantity INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT uq_product_size_color UNIQUE (product_id, size, color),
    CONSTRAINT uq_variant_product_pair UNIQUE (variant_id, product_id),
    FOREIGN KEY (product_id) REFERENCES products(product_id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 5. CART
CREATE TABLE IF NOT EXISTS cart (
    cart_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    variant_id INT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT uq_cart_customer_variant UNIQUE (customer_id, variant_id),
    FOREIGN KEY (customer_id) REFERENCES users(user_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (variant_id) REFERENCES product_variants(variant_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CHECK (quantity > 0)
) ENGINE=InnoDB;

-- 6. ORDERS
CREATE TABLE IF NOT EXISTS orders (
    order_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    receiver_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    shipping_address TEXT NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL DEFAULT 0,
    delivery_charge DECIMAL(10,2) NOT NULL DEFAULT 0,
    total_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    payment_method ENUM('COD','bKash','Nagad','Card','Bank Transfer') DEFAULT 'COD',
    payment_status ENUM('Pending','Paid','Failed','Refunded') DEFAULT 'Pending',
    transaction_reference VARCHAR(150) DEFAULT NULL,
    order_status ENUM('Pending','Processing','Shipped','Delivered','Cancelled') DEFAULT 'Pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES users(user_id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CHECK (subtotal >= 0),
    CHECK (delivery_charge >= 0),
    CHECK (total_amount >= 0),
    INDEX idx_orders_customer (customer_id),
    INDEX idx_orders_status (order_status)
) ENGINE=InnoDB;

-- 7. ORDER ITEMS
CREATE TABLE IF NOT EXISTS order_items (
    order_item_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    variant_id INT UNSIGNED NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    size VARCHAR(20) NOT NULL,
    color VARCHAR(50) NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2)
        GENERATED ALWAYS AS (quantity * unit_price) STORED,
    FOREIGN KEY (order_id) REFERENCES orders(order_id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (variant_id, product_id)
        REFERENCES product_variants(variant_id, product_id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CHECK (quantity > 0),
    CHECK (unit_price >= 0),
    INDEX idx_order_items_order (order_id)
) ENGINE=InnoDB;

-- 8. ORDER NOTES
CREATE TABLE IF NOT EXISTS order_notes (
    note_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    staff_id INT UNSIGNED DEFAULT NULL,
    note_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(order_id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (staff_id) REFERENCES users(user_id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 9. DELIVERIES
CREATE TABLE IF NOT EXISTS deliveries (
    delivery_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL UNIQUE,
    staff_id INT UNSIGNED DEFAULT NULL,
    delivery_address TEXT NOT NULL,
    courier VARCHAR(100) DEFAULT NULL,
    tracking_number VARCHAR(100) DEFAULT NULL,
    delivery_status ENUM('Pending','Out for Delivery','Delivered','Failed') DEFAULT 'Pending',
    delivery_date DATETIME DEFAULT NULL,
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(order_id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (staff_id) REFERENCES users(user_id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- =============================================================================
-- Sample Categories, Products, and Variants for Quick Testing
-- Note: Register the first Admin account via View/Admin/register.php.
-- =============================================================================

INSERT IGNORE INTO categories (category_id, category_name, description, category_status) VALUES
(1, 'T-Shirts', 'Soft cotton everyday t-shirts', 'Active'),
(2, 'Shirts', 'Casual and formal button-down shirts', 'Active'),
(3, 'Dresses', 'Floral and seasonal dresses', 'Active'),
(4, 'Tops', 'Trendy lightweight tops and blouses', 'Active');

INSERT IGNORE INTO products (product_id, product_name, category_id, description, price, image_url, created_by, product_status) VALUES
(1, 'Blush Cotton T-Shirt', 1, 'Comfortable 100% cotton t-shirt in a soft blush pink tone.', 650.00, 'uploads/products/blush-cotton-tshirt.jpg', NULL, 'Active'),
(2, 'Sage Linen Shirt', 2, 'Breathable relaxed-fit shirt crafted for warm weather.', 1450.00, 'uploads/products/sage-linen-shirt.jpg', NULL, 'Active'),
(3, 'Petal Summer Dress', 3, 'Lightweight midi dress with a delicate pastel pattern.', 2200.00, 'uploads/products/petal-summer-dress.jpg', NULL, 'Active'),
(4, 'Meadow Ribbed Top', 4, 'Simple ribbed knit top that pairs easily with jeans or skirts.', 890.00, 'uploads/products/meadow-ribbed-top.jpg', NULL, 'Active');

INSERT IGNORE INTO product_variants (variant_id, product_id, sku, size, color, stock_quantity) VALUES
(1, 1, 'TSH-BLUSH-S', 'S', 'Blush Pink', 20),
(2, 1, 'TSH-BLUSH-M', 'M', 'Blush Pink', 15),
(3, 1, 'TSH-BLUSH-L', 'L', 'Blush Pink', 4),
(4, 2, 'SHT-SAGE-M', 'M', 'Sage Green', 12),
(5, 2, 'SHT-SAGE-L', 'L', 'Sage Green', 8),
(6, 3, 'DRS-PETAL-S', 'S', 'Rose', 10),
(7, 3, 'DRS-PETAL-M', 'M', 'Rose', 3),
(8, 4, 'TOP-MEADOW-M', 'M', 'Olive Green', 18),
(9, 4, 'TOP-MEADOW-L', 'L', 'White', 10);

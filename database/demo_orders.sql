-- =============================================================================
-- File: database/demo_orders.sql
-- Project: Clothing Brand Management System
-- Purpose: Insert sample orders, order items, processing notes, and deliveries.
--
-- Prerequisites (import in this order):
--   1. database/clothing_brand.sql
--   2. database/demo_accounts.sql
--   3. database/demo_orders.sql
--
-- Notes:
--   - Uses INSERT IGNORE with fixed IDs so importing again won't duplicate rows.
--   - Does NOT insert into the generated column order_items.subtotal.
-- =============================================================================

USE clothing_brand_db;

SET @customer_id = (SELECT user_id FROM users WHERE email = 'customer@brand.com' LIMIT 1);
SET @staff_id    = (SELECT user_id FROM users WHERE email = 'staff@brand.com' LIMIT 1);

-- 1. DEMO ORDERS (covers all 5 statuses: Delivered, Shipped, Processing, Pending, Cancelled)
INSERT IGNORE INTO orders (
    order_id, customer_id, receiver_name, phone, shipping_address,
    subtotal, delivery_charge, total_amount,
    payment_method, payment_status, transaction_reference, order_status, order_date
) VALUES
(1, @customer_id, 'Jabonnasa Mim', '01700000003', 'House 12, Road 5, Dhanmondi, Dhaka',
    2190.00, 80.00, 2270.00, 'bKash', 'Paid', 'BKS2026122501', 'Delivered', DATE_SUB(NOW(), INTERVAL 7 DAY)),
(2, @customer_id, 'Nusrat Jahan', '01711112222', 'Flat 4B, Banani, Dhaka',
    2200.00, 80.00, 2280.00, 'Nagad', 'Paid', 'NGD2026122702', 'Shipped', DATE_SUB(NOW(), INTERVAL 4 DAY)),
(3, @customer_id, 'Jabonnasa Mim', '01700000003', 'House 12, Road 5, Dhanmondi, Dhaka',
    2100.00, 80.00, 2180.00, 'COD', 'Pending', NULL, 'Processing', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(4, @customer_id, 'Farhana Akter', '01822223333', 'Sector 7, Uttara, Dhaka',
    1780.00, 80.00, 1860.00, 'COD', 'Pending', NULL, 'Pending', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(5, @customer_id, 'Rafiqul Islam', '01933334444', 'Mirpur 10, Dhaka',
    1450.00, 80.00, 1530.00, 'Card', 'Refunded', 'CRD2026122005', 'Cancelled', DATE_SUB(NOW(), INTERVAL 10 DAY));

-- 2. DEMO ORDER ITEMS (matching products & product_variants from clothing_brand.sql)
INSERT IGNORE INTO order_items (
    order_item_id, order_id, product_id, variant_id,
    product_name, size, color, quantity, unit_price
) VALUES
(1, 1, 1, 2, 'Blush Cotton T-Shirt', 'M', 'Blush Pink', 2, 650.00),
(2, 1, 4, 8, 'Meadow Ribbed Top',    'M', 'Olive Green', 1, 890.00),
(3, 2, 3, 6, 'Petal Summer Dress',   'S', 'Rose',        1, 2200.00),
(4, 3, 2, 4, 'Sage Linen Shirt',     'M', 'Sage Green',  1, 1450.00),
(5, 3, 1, 1, 'Blush Cotton T-Shirt', 'S', 'Blush Pink',  1, 650.00),
(6, 4, 4, 9, 'Meadow Ribbed Top',    'L', 'White',       2, 890.00),
(7, 5, 2, 5, 'Sage Linen Shirt',     'L', 'Sage Green',  1, 1450.00);

-- 3. DEMO ORDER PROCESSING NOTES
INSERT IGNORE INTO order_notes (note_id, order_id, staff_id, note_text, created_at) VALUES
(1, 1, @staff_id, 'Quality checked, packed in blush tissue wrap, handed to Steadfast.', DATE_SUB(NOW(), INTERVAL 6 DAY)),
(2, 2, @staff_id, 'Shipped via Pathao Courier. Tracking sent to customer.', DATE_SUB(NOW(), INTERVAL 3 DAY)),
(3, 3, @staff_id, 'Order confirmed by phone. Currently packing items.', DATE_SUB(NOW(), INTERVAL 1 DAY));

-- 4. DEMO DELIVERIES
INSERT IGNORE INTO deliveries (
    delivery_id, order_id, staff_id, delivery_address,
    courier, tracking_number, delivery_status, delivery_date, notes
) VALUES
(1, 1, @staff_id, 'House 12, Road 5, Dhanmondi, Dhaka',
    'Steadfast', 'STF-2026-1001', 'Delivered', DATE_SUB(NOW(), INTERVAL 5 DAY), 'Received by customer.'),
(2, 2, @staff_id, 'Flat 4B, Banani, Dhaka',
    'Pathao', 'PTH-2026-2002', 'Out for Delivery', DATE_ADD(NOW(), INTERVAL 1 DAY), 'Rider assigned for afternoon delivery.'),
(3, 3, @staff_id, 'House 12, Road 5, Dhanmondi, Dhaka',
    'RedX', 'RDX-2026-3003', 'Pending', NULL, 'Waiting for parcel pickup.');

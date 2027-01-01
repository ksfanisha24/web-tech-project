-- =============================================================================
-- File: database/demo_products.sql
-- Project: Clothing Brand Management System
-- Purpose: Add 22 more clothing products (total 26), 4 new categories,
--          and 47 variants with local Unsplash images in uploads/products/.
--
-- Prerequisites:
--   1. Import database/clothing_brand.sql first.
--   2. Keep the downloaded images inside uploads/products/.
-- =============================================================================

USE clothing_brand_db;

-- 1. EXTRA CATEGORIES
INSERT IGNORE INTO categories (category_id, category_name, description, category_status) VALUES
(5, 'Skirts',   'Flowing midi and maxi skirts',        'Active'),
(6, 'Sweaters', 'Soft knitwear and cozy pullovers',    'Active'),
(7, 'Jackets',  'Tailored blazers and trench coats',   'Active'),
(8, 'Pants',    'Wide-leg and tailored everyday pants','Active');

-- 2. 22 ADDITIONAL PRODUCTS (IDs 5 - 26)
INSERT IGNORE INTO products (product_id, product_name, category_id, description, price, image_url, created_by, product_status) VALUES
(5, 'Cloud White Essential Tee', 1, 'Minimalist pure white crew neck cotton t-shirt.', 590.00, 'uploads/products/cloud-white-tee.jpg', NULL, 'Active'),
(6, 'Relaxed Everyday White Tee', 1, 'Soft relaxed-fit white tee designed for effortless daily wear.', 620.00, 'uploads/products/relaxed-white-tee.jpg', NULL, 'Active'),
(7, 'Garden Fresh Crew Tee', 1, 'Breathable organic cotton crew tee for sunny outdoor days.', 680.00, 'uploads/products/garden-fresh-tee.jpg', NULL, 'Active'),
(8, 'Crisp Cotton Button Shirt', 2, 'Structured white button-down shirt for smart casual outfits.', 1350.00, 'uploads/products/crisp-cotton-shirt.jpg', NULL, 'Active'),
(9, 'Breeze White Linen Shirt', 2, 'Airy pure linen shirt with a soft natural drape.', 1550.00, 'uploads/products/breeze-white-linen-shirt.jpg', NULL, 'Active'),
(10, 'Ocean Stripe Button Shirt', 2, 'Classic blue and white striped long-sleeve cotton shirt.', 1490.00, 'uploads/products/ocean-stripe-shirt.jpg', NULL, 'Active'),
(11, 'Mint Stripe Tie Shirt', 2, 'Playful green and white striped summer tie-front shirt.', 1390.00, 'uploads/products/mint-stripe-tie-shirt.jpg', NULL, 'Active'),
(12, 'Cherry Plaid Picnic Dress', 3, 'Charming white and red plaid dress with a flared skirt.', 2350.00, 'uploads/products/cherry-plaid-dress.jpg', NULL, 'Active'),
(13, 'Botanical Garden Dress', 3, 'Fresh floral print dress inspired by spring garden tones.', 2450.00, 'uploads/products/botanical-garden-dress.jpg', NULL, 'Active'),
(14, 'Rosebud Party Dress', 3, 'Elegant rose pink occasion dress with delicate tailoring.', 2890.00, 'uploads/products/rosebud-party-dress.jpg', NULL, 'Active'),
(15, 'Ruby Silk Neckline Blouse', 4, 'Smooth satin-finish blouse with a flattering classic neckline.', 1190.00, 'uploads/products/ruby-silk-blouse.jpg', NULL, 'Active'),
(16, 'Ivory Off-Shoulder Blouse', 4, 'Light romantic ivory off-shoulder top for warm evenings.', 1150.00, 'uploads/products/ivory-off-shoulder-top.jpg', NULL, 'Active'),
(17, 'Teal Breeze Midi Skirt', 5, 'Soft flowing midi skirt in a calming teal green shade.', 1290.00, 'uploads/products/teal-breeze-midi-skirt.jpg', NULL, 'Active'),
(18, 'Flowing Garden Maxi Skirt', 5, 'Twirl-ready floral maxi skirt with a comfortable high waist.', 1650.00, 'uploads/products/flowing-garden-skirt.jpg', NULL, 'Active'),
(19, 'Rose Cable-Knit Sweater', 6, 'Cozy pastel pink cable-knit sweater crafted for cool days.', 1850.00, 'uploads/products/rose-cable-knit-sweater.jpg', NULL, 'Active'),
(20, 'Blush Soft Knit Sweater', 6, 'Lightweight blush pink everyday knit pullover.', 1720.00, 'uploads/products/blush-soft-knit-sweater.jpg', NULL, 'Active'),
(21, 'Sage Knit Pullover', 6, 'Earthy sage green knitted sweater with a soft brushed finish.', 1790.00, 'uploads/products/sage-hanger-sweater.jpg', NULL, 'Active'),
(22, 'Mocha Cozy Knit Sweater', 6, 'Warm mocha brown textured knit sweater for layered looks.', 1690.00, 'uploads/products/mocha-cozy-sweater.jpg', NULL, 'Active'),
(23, 'Classic Sand Trench Coat', 7, 'Timeless belted trench coat in warm sand beige.', 3490.00, 'uploads/products/sand-trench-coat.jpg', NULL, 'Active'),
(24, 'Tailored Pink Gingham Blazer', 7, 'Chic pastel pink gingham blazer for playful smart styling.', 2950.00, 'uploads/products/pink-gingham-blazer.jpg', NULL, 'Active'),
(25, 'Sand Wide-Leg Trousers', 8, 'Relaxed high-waist beige wide-leg trousers in breathable fabric.', 1590.00, 'uploads/products/sand-wide-leg-trousers.jpg', NULL, 'Active'),
(26, 'Midnight Tailored Pants', 8, 'Polished navy blue straight-leg pants with side pockets.', 1690.00, 'uploads/products/midnight-tailored-pants.jpg', NULL, 'Active');

-- 3. PRODUCT VARIANTS
INSERT IGNORE INTO product_variants (product_id, sku, size, color, stock_quantity) VALUES
(5, 'TSH-CLDW-S', 'S', 'White', 25),
(5, 'TSH-CLDW-M', 'M', 'White', 20),
(5, 'TSH-CLDW-L', 'L', 'White', 15),
(6, 'TSH-RLXW-M', 'M', 'Off White', 18),
(6, 'TSH-RLXW-L', 'L', 'Off White', 12),
(7, 'TSH-GRDN-S', 'S', 'Ivory', 14),
(7, 'TSH-GRDN-M', 'M', 'Ivory', 16),
(8, 'SHT-CRSP-S', 'S', 'White', 12),
(8, 'SHT-CRSP-M', 'M', 'White', 15),
(8, 'SHT-CRSP-L', 'L', 'White', 8),
(9, 'SHT-BRZW-M', 'M', 'White', 10),
(9, 'SHT-BRZW-L', 'L', 'Cream', 9),
(10, 'SHT-OCNS-S', 'S', 'Blue Stripe', 11),
(10, 'SHT-OCNS-M', 'M', 'Blue Stripe', 14),
(11, 'SHT-MNTS-S', 'S', 'Mint Stripe', 10),
(11, 'SHT-MNTS-M', 'M', 'Mint Stripe', 12),
(12, 'DRS-CHRY-S', 'S', 'Red Plaid', 8),
(12, 'DRS-CHRY-M', 'M', 'Red Plaid', 6),
(13, 'DRS-BOTN-S', 'S', 'Floral', 9),
(13, 'DRS-BOTN-M', 'M', 'Floral', 11),
(14, 'DRS-RSBD-S', 'S', 'Rose Pink', 5),
(14, 'DRS-RSBD-M', 'M', 'Rose Pink', 4),
(15, 'TOP-RUBY-S', 'S', 'Ruby', 13),
(15, 'TOP-RUBY-M', 'M', 'Ruby', 10),
(16, 'TOP-IVRY-S', 'S', 'Ivory', 12),
(16, 'TOP-IVRY-M', 'M', 'Ivory', 9),
(17, 'SKT-TEAL-S', 'S', 'Teal Green', 10),
(17, 'SKT-TEAL-M', 'M', 'Teal Green', 8),
(18, 'SKT-FLWG-S', 'S', 'Multicolor', 7),
(18, 'SKT-FLWG-M', 'M', 'Multicolor', 10),
(19, 'SWT-RSCK-S', 'S', 'Blush Pink', 9),
(19, 'SWT-RSCK-M', 'M', 'Blush Pink', 7),
(20, 'SWT-BLSK-M', 'M', 'Soft Pink', 11),
(20, 'SWT-BLSK-L', 'L', 'Soft Pink', 6),
(21, 'SWT-SAGE-M', 'M', 'Sage Green', 10),
(21, 'SWT-SAGE-L', 'L', 'Sage Green', 8),
(22, 'SWT-MCHA-M', 'M', 'Mocha', 12),
(22, 'SWT-MCHA-L', 'L', 'Mocha', 9),
(23, 'JKT-SNDT-S', 'S', 'Sand Beige', 5),
(23, 'JKT-SNDT-M', 'M', 'Sand Beige', 7),
(24, 'JKT-PKGB-S', 'S', 'Pink Gingham', 6),
(24, 'JKT-PKGB-M', 'M', 'Pink Gingham', 4),
(25, 'PNT-SWLT-S', 'S', 'Beige', 11),
(25, 'PNT-SWLT-M', 'M', 'Beige', 14),
(25, 'PNT-SWLT-L', 'L', 'Beige', 8),
(26, 'PNT-MDNT-M', 'M', 'Navy Blue', 10),
(26, 'PNT-MDNT-L', 'L', 'Navy Blue', 12);

<?php
/**
 * File: Model/Customer/CartModel.php
 * Purpose: Shopping cart database operations for Customers.
 *
 * MVC Responsibility:
 * - Model layer (Customer Role Module).
 * - Manages items saved in the shared `cart` table for each Customer.
 *
 * Planned Features / Operations:
 * - Add a product variant to the Customer's cart (with quantity checks against stock).
 * - Retrieve all items currently in the Customer's cart with calculated subtotals.
 * - Update item quantities or remove items from the cart.
 * - Clear the Customer's cart after successful checkout.
 *
 * Dependencies:
 * - `Model/Database.php``Model/Database.php`
 * - Shared database tables: `cart``products``product_variants`.
 *
 * Files to Include / Require:
 * - Should use `require_once dirname(__DIR__) . '/Database.php';`
 *
 * Module Communication:
 * - Called by `Controller/Customer/CartController.php` and
 *   `Controller/Customer/CheckoutController.php`.
 * - Must NOT contain HTML or presentation logic.
 *
 * Responsible Team Member / Role:
 * - Member 3 — Customer.
 */

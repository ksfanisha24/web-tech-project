<?php
/**
 * File: Controller/Customer/ProductController.php
 * Purpose: Handles Customer product browsingsearchingfilteringand detail requests.
 *
 * MVC Responsibility:
 * - Controller layer (Customer Role Module).
 * - Connects catalog browsing requests with the shared `Model/ProductModel.php`.
 *
 * Planned Features / Operations:
 * - Listfilter products by categorysearch keywordpriceor variant.
 * - Fetch full detailsavailable variants for a selected product ID.
 * - Load `View/Customer/products.php` or `View/Customer/product_details.php`.
 *
 * Dependencies:
 * - `Model/ProductModel.php``Model/Database.php`
 * - `View/Customer/products.php``View/Customer/product_details.php`
 *
 * Files to Include / Require:
 * - Should use `require_once` to load `Model/ProductModel.php`DB config.
 *
 * Module Communication:
 * - Communicates with shared `Model/ProductModel.php`.
 * - Renders `View/Customer/products.php``View/Customer/product_details.php`.
 *
 * Responsible Team Member / Role:
 * - Member 3 — Customer.
 */

<?php
/**
 * File: Model/Customer/CustomerModel.php
 * Purpose: Core Customer-specific database operations (account profilepreferences).
 *
 * MVC Responsibility:
 * - Model layer (Customer Role Module).
 * - Manages Customer-specific account queries against the shared `users` table.
 *
 * Planned Features / Operations:
 * - Retrieveupdate Customer profile information (namecontactshipping address).
 * - Manage profile picture path (stored under `uploads/profiles/`).
 * - Fetch featured or recommended items for the Customer homepage if needed.
 *
 * Dependencies:
 * - `Model/Database.php``Model/Database.php`and optionally `Model/UserModel.php`.
 * - Shared database: `clothing_brand_db`.
 *
 * Files to Include / Require:
 * - Should use `require_once dirname(__DIR__) . '/Database.php';`
 *
 * Module Communication:
 * - Called by `Controller/Customer/CustomerHomeController.php`.
 * - Must NOT contain HTML or presentation logic.
 *
 * Responsible Team Member / Role:
 * - Member 3 — Customer.
 */

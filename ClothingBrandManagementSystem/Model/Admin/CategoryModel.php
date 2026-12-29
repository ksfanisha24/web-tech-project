<?php
/**
 * File: Model/Admin/CategoryModel.php
 * Purpose: Admin-related product category database operations.
 *
 * MVC Responsibility:
 * - Model layer (Admin Role Module).
 * - Manages clothing categories stored in the shared `categories` table.
 *
 * Planned Features / Operations:
 * - Retrieve all categories (and product counts per category).
 * - Create new categories with optional image paths (`uploads/categories/`).
 * - Update category namesdescriptionsand status.
 * - Delete or deactivate unused categories safely.
 *
 * Dependencies:
 * - `Model/Database.php``Model/Database.php`
 * - Shared database table: `categories` in `clothing_brand_db`.
 *
 * Files to Include / Require:
 * - Should use `require_once dirname(__DIR__) . '/Database.php';`
 *
 * Module Communication:
 * - Called by `Controller/Admin/CategoryController.php`.
 * - Categories are read by shared/customer product browsing modules.
 * - Must NOT contain HTML or presentation logic.
 *
 * Responsible Team Member / Role:
 * - Member 1 — Admin.
 */

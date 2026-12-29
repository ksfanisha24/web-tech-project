<?php
/**
 * File: View/Admin/manage_categories.php
 * Purpose: Admin interface for managing product categories.
 *
 * MVC Responsibility:
 * - View layer (Admin Role Module).
 * - Displays category listingsforms for adding/updating categories.
 *
 * Planned Features / Operations:
 * - Table of categories with optional image preview (`uploads/categories/`).
 * - Add/edit category formdelete/deactivate actions.
 *
 * Dependencies:
 * - `View/Shared/Header.php``View/Shared/Navbar.php``View/Shared/Footer.php`
 * - `assets/Admin/css/admin.css``assets/Admin/js/admin.js`
 *
 * Files to Include / Require:
 * - Should include shared layout files via `require_once` when implemented.
 *
 * Module Communication:
 * - Rendered by `Controller/Admin/CategoryController.php` with data from
 *   `Model/Admin/CategoryModel.php`.
 * - Must NOT contain database queries.
 *
 * Responsible Team Member / Role:
 * - Member 1 — Admin.
 */

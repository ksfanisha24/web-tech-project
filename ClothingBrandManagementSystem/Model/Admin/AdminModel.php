<?php
/**
 * File: Model/Admin/AdminModel.php
 * Purpose: Core Admin-specific database operations (dashboard metricsadmin profile).
 *
 * MVC Responsibility:
 * - Model layer (Admin Role Module).
 * - Provides data access for the Admin dashboard overviewAdmin profile management.
 *
 * Planned Features / Operations:
 * - Retrieve summary statistics for the Admin dashboard (total usersproducts,
 *   categoriesordersetc.).
 * - Fetchupdate the logged-in Admin's profile detailsprofile image path
 *   (stored under `uploads/profiles/`).
 *
 * Dependencies:
 * - `Model/Database.php``Model/Database.php`and optionally `Model/UserModel.php`.
 * - Shared database: `clothing_brand_db`.
 *
 * Files to Include / Require:
 * - Should use `require_once dirname(__DIR__) . '/Database.php';`
 *
 * Module Communication:
 * - Called by `Controller/Admin/AdminDashboardController.php`.
 * - Must NOT contain HTML or presentation logic.
 *
 * Responsible Team Member / Role:
 * - Member 1 — Admin.
 */

<?php
/**
 * File: View/Admin/dashboard.php
 * Purpose: Admin dashboard overview page UI.
 *
 * MVC Responsibility:
 * - View layer (Admin Role Module).
 * - Displays high-level system statisticsquick links for Admin tasks.
 *
 * Planned Features / Operations:
 * - Summary cards (total usersproductscategoriesorders).
 * - Quick navigation to manage usersproductscategoriesand profile.
 * - Recent system activity overview placeholder.
 *
 * Dependencies:
 * - `View/Shared/Header.php``View/Shared/Navbar.php``View/Shared/Footer.php`
 * - `assets/Admin/css/admin.css``assets/Admin/js/admin.js`
 *
 * Files to Include / Require:
 * - Should include shared layout files via `require_once` when implemented.
 *
 * Module Communication:
 * - Rendered by `Controller/Admin/AdminDashboardController.php` with data from
 *   `Model/Admin/AdminModel.php`.
 * - Must NOT contain database queries.
 *
 * Responsible Team Member / Role:
 * - Member 1 — Admin.
 */

<?php
/**
 * File: Controller/Admin/AdminDashboardController.php
 * Purpose: Handles requests for the Admin dashboardAdmin profile page.
 *
 * MVC Responsibility:
 * - Controller layer (Admin Role Module).
 * - Coordinates between `Model/Admin/AdminModel.php`Admin dashboard/profile views.
 *
 * Planned Features / Operations:
 * - Enforce Admin session/role authorization.
 * - Load dashboard metrics (usersproductscategoriesorders counts).
 * - Handle Admin profile update requestsprofile picture uploads (`uploads/profiles/`).
 *
 * Dependencies:
 * - `Model/Admin/AdminModel.php``Model/Database.php`
 * - `View/Admin/dashboard.php``View/Admin/profile.php`
 *
 * Files to Include / Require:
 * - Should use `require_once` to load `Model/Admin/AdminModel.php`shared DB config.
 *
 * Module Communication:
 * - Passes prepared metrics/profile data to `View/Admin/dashboard.php``profile.php`.
 *
 * Responsible Team Member / Role:
 * - Member 1 — Admin.
 */

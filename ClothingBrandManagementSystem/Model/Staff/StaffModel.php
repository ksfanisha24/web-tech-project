<?php
/**
 * File: Model/Staff/StaffModel.php
 * Purpose: Core Staff-specific database operations (dashboard metricsprofile).
 *
 * MVC Responsibility:
 * - Model layer (Staff Role Module).
 * - Provides summary metrics for the Staff dashboardStaff profile management.
 *
 * Planned Features / Operations:
 * - Retrieve counts of assignedpendingprocessingand completed orders.
 * - Fetchupdate the logged-in Staff member's profile information.
 *
 * Dependencies:
 * - `Model/Database.php``Model/Database.php`and optionally `Model/UserModel.php`.
 * - Shared database: `clothing_brand_db`.
 *
 * Files to Include / Require:
 * - Should use `require_once dirname(__DIR__) . '/Database.php';`
 *
 * Module Communication:
 * - Called by `Controller/Staff/StaffDashboardController.php`.
 * - Must NOT contain HTML or presentation logic.
 *
 * Responsible Team Member / Role:
 * - Member 4 — Staff.
 */

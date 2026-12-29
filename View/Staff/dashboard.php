<?php
/**
 * File: View/Staff/dashboard.php
 * Purpose: Staff dashboard overview page UI.
 *
 * MVC Responsibility:
 * - View layer (Staff Role Module).
 * - Displays order fulfillment workloadquick navigation for Staff.
 *
 * Planned Features / Operations:
 * - Summary cards (pendingprocessingout-for-deliverycompleted orders).
 * - Quick links to ordersprocessing notesdeliverycompleted ordersand profile.
 *
 * Dependencies:
 * - `View/Shared/Header.php``View/Shared/Navbar.php``View/Shared/Footer.php`
 * - `assets/Staff/css/staff.css``assets/Staff/js/staff.js`
 *
 * Files to Include / Require:
 * - Should include shared layout files via `require_once` when implemented.
 *
 * Module Communication:
 * - Rendered by `Controller/Staff/StaffDashboardController.php` with data from
 *   `Model/Staff/StaffModel.php`.
 * - Must NOT contain database queries.
 *
 * Responsible Team Member / Role:
 * - Member 4 — Staff.
 */

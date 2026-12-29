<?php
/**
 * File: View/Staff/processing_notes.php
 * Purpose: Staff interface for viewingadding internal order processing notes.
 *
 * MVC Responsibility:
 * - View layer (Staff Role Module).
 * - Displays notes associated with orders during packingfulfillment.
 *
 * Planned Features / Operations:
 * - List of chronological internal notes per order.
 * - Form to add a new processing note (e.g.packing statusspecial instructions).
 *
 * Dependencies:
 * - `View/Shared/Header.php``View/Shared/Navbar.php``View/Shared/Footer.php`
 * - `assets/Staff/css/staff.css``assets/Staff/js/staff.js`
 *
 * Files to Include / Require:
 * - Should include shared layout files via `require_once` when implemented.
 *
 * Module Communication:
 * - Rendered by `Controller/Staff/OrderNoteController.php`.
 * - Must NOT contain database queries.
 *
 * Responsible Team Member / Role:
 * - Member 4 — Staff.
 */

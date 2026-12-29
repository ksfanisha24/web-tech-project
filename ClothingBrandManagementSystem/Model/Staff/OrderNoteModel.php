<?php
/**
 * File: Model/Staff/OrderNoteModel.php
 * Purpose: Internal order processing notes database operations for Staff.
 *
 * MVC Responsibility:
 * - Model layer (Staff Role Module).
 * - Manages internal notes attached to orders during packingfulfillment.
 *
 * Planned Features / Operations:
 * - Add new processing notes linked to an order IDstaff user ID.
 * - Retrieve chronological notes for a specific order.
 * - Update or remove draft notes if permitted.
 *
 * Dependencies:
 * - `Model/Database.php``Model/Database.php`
 * - Shared database tables: `order_notes``orders``users`.
 *
 * Files to Include / Require:
 * - Should use `require_once dirname(__DIR__) . '/Database.php';`
 *
 * Module Communication:
 * - Called by `Controller/Staff/OrderNoteController.php`.
 * - Must NOT contain HTML or presentation logic.
 *
 * Responsible Team Member / Role:
 * - Member 4 — Staff.
 */

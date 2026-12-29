<?php
/**
 * File: View/Customer/login.php
 * Purpose: Customer login page UI.
 *
 * MVC Responsibility:
 * - View layer (Customer Role Module).
 * - Presents the login form for registered customers.
 *
 * Planned Features / Operations:
 * - Emailpassword login form.
 * - Authentication error/status messageslink to `View/Customer/register.php`.
 *
 * Dependencies:
 * - `View/Shared/Header.php``View/Shared/Footer.php`
 * - `assets/common/css/common.css``assets/Customer/css/customer.css``assets/Customer/js/customer.js`
 *
 * Files to Include / Require:
 * - Should include shared layout files via `require_once` when implemented.
 *
 * Module Communication:
 * - Submits credentials to `Controller/Shared/AuthController.php`.
 * - Must NOT contain database queries.
 *
 * Responsible Team Member / Role:
 * - Member 3 — Customer.
 */

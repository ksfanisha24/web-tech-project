<?php
/**
 * File: Controller/Admin/UserController.php
 * Purpose: Receiveshandles Admin user-management requests.
 *
 * MVC Responsibility:
 * - Controller layer (Admin Role Module).
 * - Coordinates user-management actions between the modelAdmin view.
 *
 * Planned Features / Operations:
 * - Enforce Admin authorization before processing any request.
 * - Validate incoming user creationupdaterole changeand status toggle data.
 * - Call relevant methods in `Model/Admin/UserManagementModel.php`.
 * - Load or select `View/Admin/manage_users.php` with updated datafeedback messages.
 *
 * Dependencies:
 * - `Model/Admin/UserManagementModel.php``Model/Database.php`
 * - `View/Admin/manage_users.php`
 *
 * Files to Include / Require:
 * - Should use `require_once` to load `Model/Admin/UserManagementModel.php`
 *  shared database configuration when needed.
 *
 * Module Communication:
 * - Communicates with `Model/Admin/UserManagementModel.php` for database operations.
 * - Renders `View/Admin/manage_users.php`.
 *
 * Responsible Team Member / Role:
 * - Member 1 — Admin.
 */

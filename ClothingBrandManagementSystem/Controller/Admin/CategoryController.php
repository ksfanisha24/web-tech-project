<?php
/**
 * File: Controller/Admin/CategoryController.php
 * Purpose: Handles Admin product category management requests.
 *
 * MVC Responsibility:
 * - Controller layer (Admin Role Module).
 * - Connects category forms/actions with `Model/Admin/CategoryModel.php`.
 *
 * Planned Features / Operations:
 * - Enforce Admin authorization.
 * - Validate category inputoptional uploaded image (`uploads/categories/`).
 * - Handle createupdateand delete/deactivate category requests.
 * - Load `View/Admin/manage_categories.php`.
 *
 * Dependencies:
 * - `Model/Admin/CategoryModel.php``Model/Database.php`
 * - `View/Admin/manage_categories.php`
 *
 * Files to Include / Require:
 * - Should use `require_once` to load `Model/Admin/CategoryModel.php`DB config.
 *
 * Module Communication:
 * - Communicates with `Model/Admin/CategoryModel.php`.
 * - Renders `View/Admin/manage_categories.php`.
 *
 * Responsible Team Member / Role:
 * - Member 1 — Admin.
 */

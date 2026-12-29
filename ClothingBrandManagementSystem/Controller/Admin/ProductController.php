<?php
/**
 * File: Controller/Admin/ProductController.php
 * Purpose: Handles Admin productproduct-variant management requests.
 *
 * MVC Responsibility:
 * - Controller layer (Admin Role Module).
 * - Connects Admin product forms/actions with `Model/Admin/ProductManagementModel.php`.
 *
 * Planned Features / Operations:
 * - Enforce Admin authorization.
 * - Validate product fields (namecategorypricedescriptionvariants).
 * - Validatesafely store uploaded product images in `uploads/products/`.
 * - Handle createeditactivate/deactivateand delete product requests.
 * - Load `View/Admin/manage_products.php`.
 *
 * Dependencies:
 * - `Model/Admin/ProductManagementModel.php``Model/Admin/CategoryModel.php``Model/Database.php`
 * - `View/Admin/manage_products.php`
 *
 * Files to Include / Require:
 * - Should use `require_once` to load `Model/Admin/ProductManagementModel.php`DB config.
 *
 * Module Communication:
 * - Communicates with `ProductManagementModel``CategoryModel`.
 * - Renders `View/Admin/manage_products.php`.
 *
 * Responsible Team Member / Role:
 * - Member 1 — Admin.
 */

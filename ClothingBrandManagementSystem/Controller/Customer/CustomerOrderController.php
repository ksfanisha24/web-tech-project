<?php
/**
 * File: Controller/Customer/CustomerOrderController.php
 * Purpose: Handles Customer order history viewingorder detail requests.
 *
 * MVC Responsibility:
 * - Controller layer (Customer Role Module).
 * - Connects Customer order history requests with `CustomerOrderModel`.
 *
 * Planned Features / Operations:
 * - Enforce Customer authorization (customers may only view their own orders).
 * - Retrieve order history listindividual order details/delivery status.
 * - Handle eligible order cancellations if supported.
 * - Load `View/Customer/order_history.php`.
 *
 * Dependencies:
 * - `Model/Customer/CustomerOrderModel.php``Model/Database.php`
 * - `View/Customer/order_history.php`
 *
 * Files to Include / Require:
 * - Should use `require_once` to load `Model/Customer/CustomerOrderModel.php`DB config.
 *
 * Module Communication:
 * - Communicates with `Model/Customer/CustomerOrderModel.php`.
 * - Renders `View/Customer/order_history.php`.
 *
 * Responsible Team Member / Role:
 * - Member 3 — Customer.
 */

<?php
/**
 * File: Controller/Admin/AdminDashboardController.php
 * Purpose: Provide data for the Admin dashboard.
 */

require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Model/Admin/AdminModel.php";

class AdminDashboardController {
    private $adminModel;

    public function __construct() {
        $this->adminModel = new AdminModel();
    }

    public function getDashboardData() {
        return [
            "stats" => $this->adminModel->getDashboardStats(),
            "recentOrders" => $this->adminModel->getRecentOrders(8),
            "pendingUsers" => $this->adminModel->getPendingUsers()
        ];
    }
}

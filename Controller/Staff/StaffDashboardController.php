<?php
/**
 * File: Controller/Staff/StaffDashboardController.php
 * Purpose: Load dashboard counts and pending orders for Staff.
 */

require_once __DIR__ . "/../../Model/Staff/StaffModel.php";

class StaffDashboardController {
    private $staffModel;

    public function __construct() {
        $this->staffModel = new StaffModel();
    }

    public function getDashboardData() {
        return [
            "stats" => $this->staffModel->getDashboardStats(),
            "recentOrders" => $this->staffModel->getRecentOrdersToProcess(6)
        ];
    }
}

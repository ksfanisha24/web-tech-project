<?php
/**
 * File: Controller/Manager/ManagerDashboardController.php
 * Purpose: Provide data for the Manager dashboard.
 */

require_once __DIR__ . "/../../Model/Manager/ManagerModel.php";

class ManagerDashboardController {
    private $managerModel;

    public function __construct() {
        $this->managerModel = new ManagerModel();
    }

    public function getDashboardData() {
        return [
            "stats" => $this->managerModel->getDashboardStats(),
            "lowStockAlerts" => $this->managerModel->getLowStockAlerts(5)
        ];
    }
}

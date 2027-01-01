<?php
require_once __DIR__ . "/../../Controller/Shared/functions.php";
require_once __DIR__ . "/../../Model/Manager/SalesReportModel.php";

class SalesReportController {
    private $salesModel;

    public function __construct() {
        $this->salesModel = new SalesReportModel();
    }

    private function validDate($dateStr) {
        $dateStr = trim((string) $dateStr);
        if (!preg_match("/^(\\d{4})-(\\d{2})-(\\d{2})$/", $dateStr, $m)) {
            return "";
        }
        $year = (int) $m[1];
        $month = (int) $m[2];
        $day = (int) $m[3];
        $daysInMonth = [1 => 31, 2 => 28, 3 => 31, 4 => 30, 5 => 31, 6 => 30, 7 => 31, 8 => 31, 9 => 30, 10 => 31, 11 => 30, 12 => 31];
        if (($year % 4 === 0 && $year % 100 !== 0) || ($year % 400 === 0)) {
            $daysInMonth[2] = 29;
        }
        if ($month < 1 || $month > 12 || $day < 1 || $day > $daysInMonth[$month]) {
            return "";
        }
        return $dateStr;
    }

    public function getReport($startDate = "", $endDate = "") {
        $start = $this->validDate($startDate);
        $end = $this->validDate($endDate);
        $dateError = "";

        if ($start !== "" && $end !== "" && $start > $end) {
            $dateError = "Start date cannot be after end date. Showing all orders instead.";
            $start = "";
            $end = "";
        }

        return [
            "startDate" => $start,
            "endDate" => $end,
            "dateError" => $dateError,
            "summary" => $this->salesModel->getSummary($start, $end),
            "byCategory" => $this->salesModel->getSalesByCategory($start, $end),
            "topProducts" => $this->salesModel->getTopProducts(5, $start, $end),
            "orders" => $this->salesModel->getOrdersReport($start, $end)
        ];
    }
}

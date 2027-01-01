<?php
require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Shared/functions.php";
require_once __DIR__ . "/../../Model/Staff/DeliveryModel.php";

class DeliveryController {
    private $deliveryModel;
    private $allowedStatuses = ["Pending", "Out for Delivery", "Delivered", "Failed"];

    public function __construct() {
        $this->deliveryModel = new DeliveryModel();
    }

    public function index() {
        return [
            "deliveries" => $this->deliveryModel->getAllDeliveries(),
            "availableOrders" => $this->deliveryModel->getOrdersWithoutDelivery()
        ];
    }

    public function getDelivery($deliveryId) {
        return $this->deliveryModel->getDeliveryById($deliveryId);
    }

    public function handlePost($staffId) {
        postOnly();
        $action = (isset($_POST["action"]) && is_string($_POST["action"]) ? trim($_POST["action"]) : "");

        if ($action === "save") {
            $deliveryId = ((int) ($_POST["delivery_id"] ?? 0) > 0 ? (int) ($_POST["delivery_id"] ?? 0) : 0);
            $orderId = ((int) ($_POST["order_id"] ?? 0) > 0 ? (int) ($_POST["order_id"] ?? 0) : 0);
            $address = (isset($_POST["delivery_address"]) && is_string($_POST["delivery_address"]) ? trim($_POST["delivery_address"]) : "");
            $courier = (isset($_POST["courier"]) && is_string($_POST["courier"]) ? trim($_POST["courier"]) : "");
            $trackingNumber = (isset($_POST["tracking_number"]) && is_string($_POST["tracking_number"]) ? trim($_POST["tracking_number"]) : "");
            $status = (isset($_POST["delivery_status"]) && is_string($_POST["delivery_status"]) ? trim($_POST["delivery_status"]) : "");
            $deliveryDateRaw = (isset($_POST["delivery_date"]) && is_string($_POST["delivery_date"]) ? trim($_POST["delivery_date"]) : "");
            $notes = (isset($_POST["notes"]) && is_string($_POST["notes"]) ? trim($_POST["notes"]) : "");

            if ($address === "" || !in_array($status, $this->allowedStatuses, true)) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Delivery address and valid status are required."];
                header("Location: ../../View/Staff/delivery.php"); exit;
            }

            $deliveryDate = null;
            if ($deliveryDateRaw !== "") {
                $deliveryDate = str_replace("T", " ", $deliveryDateRaw);
                if (strlen($deliveryDate) === 16) { $deliveryDate .= ":00"; }
            }

            if ($deliveryId > 0) {
                $ok = $this->deliveryModel->updateDelivery(
                    $deliveryId, $staffId, $address,
                    $courier !== "" ? $courier : null,
                    $trackingNumber !== "" ? $trackingNumber : null,
                    $status, $deliveryDate, $notes !== "" ? $notes : null
                );
                $_SESSION["flash_messages"][] = ["type" => $ok ? "success" : "error", "message" => $ok ? "Delivery record updated." : "Could not update delivery record."];
            } else {
                if ($orderId === 0) {
                    $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Please select an order to create a delivery record."];
                    header("Location: ../../View/Staff/delivery.php"); exit;
                }
                $ok = $this->deliveryModel->createDelivery(
                    $orderId, $staffId, $address,
                    $courier !== "" ? $courier : null,
                    $trackingNumber !== "" ? $trackingNumber : null,
                    $status, $deliveryDate, $notes !== "" ? $notes : null
                );
                $_SESSION["flash_messages"][] = ["type" => $ok ? "success" : "error", "message" => $ok ? "Delivery record created." : "Could not create delivery record (order may already have one)."];
            }
            header("Location: ../../View/Staff/delivery.php"); exit;
        }
    }
}

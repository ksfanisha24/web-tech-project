<?php
/**
 * File: Controller/Customer/CustomerOrderController.php
 * Purpose: Retrieve customer order history along with items and delivery details.
 */

require_once __DIR__ . "/../../Model/Customer/CustomerOrderModel.php";

class CustomerOrderController {
    private $orderModel;

    public function __construct() {
        $this->orderModel = new CustomerOrderModel();
    }

    public function getCustomerOrders($customerId) {
        $orders = $this->orderModel->getOrdersByCustomer($customerId);
        foreach ($orders as $i => $order) {
            $orders[$i]["items"] = $this->orderModel->getOrderItems((int) $order["order_id"]);
            $orders[$i]["delivery"] = $this->orderModel->getDeliveryInfo((int) $order["order_id"]);
        }
        return $orders;
    }
}

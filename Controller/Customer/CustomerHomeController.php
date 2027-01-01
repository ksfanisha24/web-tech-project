<?php
/**
 * File: Controller/Customer/CustomerHomeController.php
 * Purpose: Load dashboard data and featured products for Customer home.
 */

require_once __DIR__ . "/../../Model/Customer/CustomerModel.php";
require_once __DIR__ . "/../../Model/ProductModel.php";

class CustomerHomeController {
    private $customerModel;
    private $productModel;

    public function __construct() {
        $this->customerModel = new CustomerModel();
        $this->productModel = new ProductModel();
    }

    public function getHomeData($customerId) {
        return [
            "stats" => $this->customerModel->getCustomerStats($customerId),
            "categories" => $this->productModel->getAllCategories(true),
            "featuredProducts" => $this->productModel->getFeaturedProducts(4)
        ];
    }
}

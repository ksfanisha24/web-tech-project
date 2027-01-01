<?php
require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Shared/functions.php";
require_once __DIR__ . "/../../Model/Manager/InventoryModel.php";

class InventoryController {
    private $inventoryModel;
    private $allowedSizes = ["S", "M", "L", "XL", "XXL", "XXXL", "Free Size"];

    public function __construct() {
        $this->inventoryModel = new InventoryModel();
    }

    public function index($categoryId = 0, $search = "", $lowStockOnly = false, $sizeFilter = "") {
        if ($sizeFilter !== "" && !in_array($sizeFilter, $this->allowedSizes, true)) { $sizeFilter = ""; }
        return [
            "categories" => $this->inventoryModel->getAllCategories(),
            "products" => $this->inventoryModel->getAllProducts(),
            "variants" => $this->inventoryModel->getInventoryVariants($categoryId, $search, $lowStockOnly, $sizeFilter)
        ];
    }

    public function handlePost($managerId) {
        postOnly();
        $action = (isset($_POST["action"]) && is_string($_POST["action"]) ? trim($_POST["action"]) : "");

        if ($action === "update_stock") {
            $variantId = ((int) ($_POST["variant_id"] ?? 0) > 0 ? (int) ($_POST["variant_id"] ?? 0) : 0);
            $stock = filter_var($_POST["stock_quantity"] ?? "", FILTER_VALIDATE_INT);

            if ($variantId === 0 || $stock === false || $stock < 0) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Please enter a valid whole stock quantity (0 or more)."];
            } elseif ($this->inventoryModel->updateStock($variantId, $stock)) {
                $_SESSION["flash_messages"][] = ["type" => "success", "message" => "Stock quantity updated."];
            } else {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Could not update stock quantity."];
            }
            header("Location: ../../View/Manager/inventory.php"); exit;
        }

        if ($action === "add_variant") {
            $productId = ((int) ($_POST["product_id"] ?? 0) > 0 ? (int) ($_POST["product_id"] ?? 0) : 0);
            $sku = (isset($_POST["sku"]) && is_string($_POST["sku"]) ? trim($_POST["sku"]) : "");
            $size = (isset($_POST["size"]) && is_string($_POST["size"]) ? trim($_POST["size"]) : "");
            $color = (isset($_POST["color"]) && is_string($_POST["color"]) ? trim($_POST["color"]) : "");
            $stock = filter_var($_POST["stock_quantity"] ?? "0", FILTER_VALIDATE_INT);

            if (!in_array($size, $this->allowedSizes, true)) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Please select a valid clothing size."];
            } elseif ($productId === 0 || $sku === "" || $color === "" || $stock === false || $stock < 0) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Product, SKU, color, and whole stock quantity (0 or more) are required."];
            } elseif ($this->inventoryModel->addVariant($productId, $sku, $size, $color, $stock)) {
                $_SESSION["flash_messages"][] = ["type" => "success", "message" => "New variant added to inventory."];
            } else {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Could not add variant. Make sure SKU and size/color combination are unique."];
            }
            header("Location: ../../View/Manager/inventory.php"); exit;
        }

        if ($action === "delete_variant") {
            $variantId = ((int) ($_POST["variant_id"] ?? 0) > 0 ? (int) ($_POST["variant_id"] ?? 0) : 0);
            if ($variantId > 0) {
                $res = $this->inventoryModel->deleteVariant($variantId);
                $_SESSION["flash_messages"][] = $res === "deleted"
                    ? ["type" => "success", "message" => "Variant deleted."]
                    : ["type" => "error", "message" => "Cannot delete variant because it belongs to existing orders."];
            }
            header("Location: ../../View/Manager/inventory.php"); exit;
        }

        if ($action === "add_product") {
            $name = (isset($_POST["product_name"]) && is_string($_POST["product_name"]) ? trim($_POST["product_name"]) : "");
            $categoryId = ((int) ($_POST["category_id"] ?? 0) > 0 ? (int) ($_POST["category_id"] ?? 0) : 0);
            $price = $_POST["price"] ?? "";
            $description = (isset($_POST["description"]) && is_string($_POST["description"]) ? trim($_POST["description"]) : "");
            $imageUrl = (isset($_POST["image_url"]) && is_string($_POST["image_url"]) ? trim($_POST["image_url"]) : "");
            $status = (isset($_POST["product_status"]) && is_string($_POST["product_status"]) ? trim($_POST["product_status"]) : "");
            $stock = filter_var($_POST["stock_quantity"] ?? "0", FILTER_VALIDATE_INT);

            if ($name === "" || strlen($name) > 150 || $categoryId === 0 || !is_numeric($price) || (float) $price < 0) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Product name, category, and non-negative price are required."];
                header("Location: ../../View/Manager/inventory.php"); exit;
            }
            if ($stock === false || $stock < 0) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Initial stock must be a whole number (0 or more)."];
                header("Location: ../../View/Manager/inventory.php"); exit;
            }

            $upload = handleProductImageUpload("product_image");
            if (!$upload["ok"]) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => $upload["message"]];
                header("Location: ../../View/Manager/inventory.php"); exit;
            }

            $uploadedPath = $upload["path"];
            if ($uploadedPath !== "") {
                $imageUrl = $uploadedPath;
            } elseif ($imageUrl !== "" && strpos($imageUrl, "uploads/products/") !== 0 && !preg_match("#^https?://#i", $imageUrl)) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Image URL must start with http:// or https://."];
                header("Location: ../../View/Manager/inventory.php"); exit;
            } elseif (strpos($imageUrl, "..") !== false) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Invalid image path."];
                header("Location: ../../View/Manager/inventory.php"); exit;
            }

            if (!in_array($status, ["Active", "Inactive"], true)) { $status = "Active"; }

            $newId = $this->inventoryModel->createProduct($name, $categoryId, $description, (float) $price, $imageUrl, $managerId, $status);
            if ($newId > 0) {
                $sku = (isset($_POST["sku"]) && is_string($_POST["sku"]) ? trim($_POST["sku"]) : "");
                $size = (isset($_POST["size"]) && is_string($_POST["size"]) ? trim($_POST["size"]) : "");
                $color = (isset($_POST["color"]) && is_string($_POST["color"]) ? trim($_POST["color"]) : "");
                if (!in_array($size, $this->allowedSizes, true)) { $size = "M"; }
                if ($sku === "") { $sku = "PRD-" . $newId . "-" . rand(100, 999); }
                if ($color === "") { $color = "Default"; }

                if ($this->inventoryModel->addVariant($newId, $sku, $size, $color, $stock)) {
                    $_SESSION["flash_messages"][] = ["type" => "success", "message" => "Product created successfully."];
                } else {
                    $_SESSION["flash_messages"][] = ["type" => "info", "message" => "Product created, but initial variant SKU could not be added."];
                }
            } else {
                if ($uploadedPath !== "" && file_exists(__DIR__ . "/../../" . $uploadedPath)) { unlink(__DIR__ . "/../../" . $uploadedPath); }
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Failed to create product."];
            }
            header("Location: ../../View/Manager/inventory.php"); exit;
        }

        if ($action === "update_product_price") {
            $productId = ((int) ($_POST["product_id"] ?? 0) > 0 ? (int) ($_POST["product_id"] ?? 0) : 0);
            $price = $_POST["price"] ?? "";
            $status = (isset($_POST["product_status"]) && is_string($_POST["product_status"]) ? trim($_POST["product_status"]) : "");

            if ($productId === 0 || !is_numeric($price) || (float) $price < 0) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Invalid product or price."];
            } else {
                if (!in_array($status, ["Active", "Inactive"], true)) { $status = "Active"; }
                if ($this->inventoryModel->updateProductPriceAndStatus($productId, (float) $price, $status)) {
                    $_SESSION["flash_messages"][] = ["type" => "success", "message" => "Product price and status updated."];
                } else {
                    $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Could not update product price and status."];
                }
            }
            header("Location: ../../View/Manager/inventory.php"); exit;
        }

        if ($action === "delete_product") {
            $productId = ((int) ($_POST["product_id"] ?? 0) > 0 ? (int) ($_POST["product_id"] ?? 0) : 0);
            if ($productId > 0) {
                $res = $this->inventoryModel->deleteProduct($productId);
                $_SESSION["flash_messages"][] = $res === "deleted"
                    ? ["type" => "success", "message" => "Product deleted."]
                    : ["type" => "info", "message" => "Product is used in past orders, so it was set to Inactive."];
            }
            header("Location: ../../View/Manager/inventory.php"); exit;
        }
    }
}

<?php
require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Shared/functions.php";
require_once __DIR__ . "/../../Model/Admin/ProductManagementModel.php";
require_once __DIR__ . "/../../Model/Admin/CategoryModel.php";

class ProductController {
    private $productModel;
    private $categoryModel;
    private $allowedStatuses = ["Active", "Inactive"];
    private $allowedSizes = ["S", "M", "L", "XL", "XXL", "XXXL", "Free Size"];

    public function __construct() {
        $this->productModel = new ProductManagementModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index($search = "", $categoryId = 0) {
        return [
            "products" => $this->productModel->getAllProducts($search, $categoryId),
            "categories" => $this->categoryModel->getAllCategories()
        ];
    }

    public function getProduct($productId) {
        return $this->productModel->getProductById($productId);
    }

    public function handlePost($adminUserId) {
        postOnly();
        $action = (isset($_POST["action"]) && is_string($_POST["action"]) ? trim($_POST["action"]) : "");

        if ($action === "save") {
            $productId = ((int) ($_POST["product_id"] ?? 0) > 0 ? (int) ($_POST["product_id"] ?? 0) : 0);
            $name = (isset($_POST["product_name"]) && is_string($_POST["product_name"]) ? trim($_POST["product_name"]) : "");
            $categoryId = ((int) ($_POST["category_id"] ?? 0) > 0 ? (int) ($_POST["category_id"] ?? 0) : 0);
            $description = (isset($_POST["description"]) && is_string($_POST["description"]) ? trim($_POST["description"]) : "");
            $price = $_POST["price"] ?? "";
            $imageUrl = (isset($_POST["image_url"]) && is_string($_POST["image_url"]) ? trim($_POST["image_url"]) : "");
            $status = (isset($_POST["product_status"]) && is_string($_POST["product_status"]) ? trim($_POST["product_status"]) : "");

            if ($name === "" || strlen($name) > 150 || $categoryId === 0 || !is_numeric($price) || (float) $price < 0) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Product name, valid category, and non-negative price are required."];
                header("Location: ../../View/Admin/manage_products.php"); exit;
            }

            $upload = handleProductImageUpload("product_image");
            if (!$upload["ok"]) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => $upload["message"]];
                header("Location: ../../View/Admin/manage_products.php"); exit;
            }

            $uploadedPath = $upload["path"];
            if ($uploadedPath !== "") {
                $imageUrl = $uploadedPath;
            } elseif ($imageUrl !== "" && strpos($imageUrl, "uploads/products/") !== 0 && !preg_match("#^https?://#i", $imageUrl)) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Image URL must start with http:// or https://."];
                header("Location: ../../View/Admin/manage_products.php"); exit;
            } elseif (strpos($imageUrl, "..") !== false) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Invalid image path."];
                header("Location: ../../View/Admin/manage_products.php"); exit;
            }

            if (!in_array($status, $this->allowedStatuses, true)) { $status = "Active"; }

            if ($productId > 0) {
                if ($this->productModel->updateProduct($productId, $name, $categoryId, $description, (float) $price, $imageUrl, $status)) {
                    $_SESSION["flash_messages"][] = ["type" => "success", "message" => "Product updated successfully."];
                } else {
                    if ($uploadedPath !== "" && file_exists(__DIR__ . "/../../" . $uploadedPath)) { unlink(__DIR__ . "/../../" . $uploadedPath); }
                    $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Could not update product."];
                }
            } else {
                $stockRaw = $_POST["stock_quantity"] ?? "0";
                $stock = filter_var($stockRaw, FILTER_VALIDATE_INT);
                if ($stock === false || $stock < 0) {
                    if ($uploadedPath !== "" && file_exists(__DIR__ . "/../../" . $uploadedPath)) { unlink(__DIR__ . "/../../" . $uploadedPath); }
                    $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Initial stock must be a whole number (0 or more)."];
                    header("Location: ../../View/Admin/manage_products.php"); exit;
                }

                $newId = $this->productModel->createProduct($name, $categoryId, $description, (float) $price, $imageUrl, $adminUserId, $status);
                if ($newId > 0) {
                    $sku = (isset($_POST["sku"]) && is_string($_POST["sku"]) ? trim($_POST["sku"]) : "");
                    $size = (isset($_POST["size"]) && is_string($_POST["size"]) ? trim($_POST["size"]) : "");
                    $color = (isset($_POST["color"]) && is_string($_POST["color"]) ? trim($_POST["color"]) : "");
                    if ($sku === "") { $sku = "PRD-" . $newId . "-" . rand(100, 999); }
                    if (!in_array($size, $this->allowedSizes, true)) { $size = "M"; }
                    if ($color === "") { $color = "Default"; }

                    if ($this->productModel->addVariant($newId, $sku, $size, $color, $stock)) {
                        $_SESSION["flash_messages"][] = ["type" => "success", "message" => "Product and initial variant added successfully."];
                    } else {
                        $_SESSION["flash_messages"][] = ["type" => "info", "message" => "Product created, but initial SKU already existed."];
                    }
                } else {
                    if ($uploadedPath !== "" && file_exists(__DIR__ . "/../../" . $uploadedPath)) { unlink(__DIR__ . "/../../" . $uploadedPath); }
                    $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Could not create product."];
                }
            }
            header("Location: ../../View/Admin/manage_products.php"); exit;
        }

        if ($action === "delete") {
            $productId = ((int) ($_POST["product_id"] ?? 0) > 0 ? (int) ($_POST["product_id"] ?? 0) : 0);
            if ($productId === 0) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Invalid product ID."];
            } else {
                $res = $this->productModel->deleteProduct($productId);
                $_SESSION["flash_messages"][] = $res === "deleted"
                    ? ["type" => "success", "message" => "Product deleted successfully."]
                    : ["type" => "info", "message" => "Product is used in past orders, so it was set to Inactive instead."];
            }
            header("Location: ../../View/Admin/manage_products.php"); exit;
        }
    }
}

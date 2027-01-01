<?php
require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Shared/functions.php";
require_once __DIR__ . "/../../Model/ProductModel.php";

class CustomerProductController {
    private $productModel;

    public function __construct() {
        $this->productModel = new ProductModel();
    }

    public function listProducts($categoryId = 0, $search = "", $sizeFilter = "") {
        if ($sizeFilter !== "" && !in_array($sizeFilter, ["S", "M", "L", "XL", "XXL", "XXXL", "Free Size"], true)) {
            $sizeFilter = "";
        }
        return [
            "categories" => $this->productModel->getAllCategories(true),
            "products" => $this->productModel->getAllActiveProducts($categoryId, $search, $sizeFilter)
        ];
    }

    public function getProductDetails($productId) {
        $product = $this->productModel->getProductById($productId);
        if (!$product || $product["product_status"] !== "Active" || $product["category_status"] !== "Active") { return null; }
        return ["product" => $product, "variants" => $this->productModel->getProductVariants($productId)];
    }
}

// AJAX / REST JSON API endpoint (matches Sir's search.php auth guard & status codes)
if (basename($_SERVER["SCRIPT_FILENAME"] ?? "") === "ProductController.php" && isset($_GET["ajax"])) {
    header("Content-Type: application/json; charset=UTF-8");
    header("Cache-Control: no-store");

    if (empty($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "Customer") {
        http_response_code(403);
        echo json_encode(["error" => "Access denied."]);
        exit;
    }

    if ($_SERVER["REQUEST_METHOD"] !== "GET") {
        http_response_code(405);
        echo json_encode(["error" => "Method not allowed. Use GET."]);
        exit;
    }

    $controller = new CustomerProductController();

    if (isset($_GET["id"])) {
        $idVal = (int) $_GET["id"];
        $details = $controller->getProductDetails($idVal > 0 ? $idVal : 0);
        if (!$details) {
            http_response_code(404);
            echo json_encode(["error" => "Product not found."]);
            exit;
        }
        echo json_encode($details);
        exit;
    }

    $data = $controller->listProducts(
        ((int) ($_GET["category"] ?? 0) > 0 ? (int) ($_GET["category"] ?? 0) : 0),
        (isset($_GET["q"]) && is_string($_GET["q"]) ? trim($_GET["q"]) : ""),
        (isset($_GET["size"]) && is_string($_GET["size"]) ? trim($_GET["size"]) : "")
    );
    foreach ($data["products"] as $i => $p) {
        $img = trim((string) ($p["image_url"] ?? ""));
        $data["products"][$i]["image_url"] = $img === "" ? "" : (strpos($img, "http") === 0 ? $img : "../../" . (substr($img, 0, 1) === "/" ? substr($img, 1) : $img));
    }
    echo json_encode(["products" => $data["products"]]);
    exit;
}

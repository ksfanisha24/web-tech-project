<?php
require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Shared/functions.php";
require_once __DIR__ . "/../../Model/Customer/CartModel.php";
require_once __DIR__ . "/../../Model/ProductModel.php";

class CartController {
    private $cartModel;
    private $productModel;

    public function __construct() {
        $this->cartModel = new CartModel();
        $this->productModel = new ProductModel();
    }

    public function getCartSummary($customerId) {
        $items = $this->cartModel->getCartItems($customerId);
        $subtotal = 0.0;
        foreach ($items as $item) { $subtotal += (float) $item["line_total"]; }
        $deliveryCharge = count($items) > 0 ? 80.00 : 0.00;
        return [
            "items" => $items,
            "subtotal" => $subtotal,
            "delivery_charge" => $deliveryCharge,
            "total" => $subtotal + $deliveryCharge
        ];
    }

    public function handlePost($customerId) {
        postOnly();
        $action = (isset($_POST["action"]) && is_string($_POST["action"]) ? trim($_POST["action"]) : "");

        if ($action === "add") {
            $variantId = ((int) ($_POST["variant_id"] ?? 0) > 0 ? (int) ($_POST["variant_id"] ?? 0) : 0);
            $productId = ((int) ($_POST["product_id"] ?? 0) > 0 ? (int) ($_POST["product_id"] ?? 0) : 0);
            $qty = filter_var($_POST["quantity"] ?? "", FILTER_VALIDATE_INT);

            if ($variantId === 0 || $qty === false || $qty < 1 || $qty > 50) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Please select a valid size/color and quantity (1–50)."];
                header("Location: ../../View/Customer/product_details.php?id=" . $productId); exit;
            }

            $variant = $this->productModel->getVariantById($variantId);
            if (!$variant || $variant["product_status"] !== "Active" || $variant["category_status"] !== "Active") {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Selected product variant is not available."];
                header("Location: ../../View/Customer/products.php"); exit;
            }

            $existing = $this->cartModel->getCartItemByVariant($customerId, $variantId);
            $desiredTotal = $qty + ($existing ? (int) $existing["quantity"] : 0);
            if ($desiredTotal > (int) $variant["stock_quantity"]) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Only " . (int) $variant["stock_quantity"] . " item(s) available in stock."];
                header("Location: ../../View/Customer/product_details.php?id=" . (int) $variant["product_id"]); exit;
            }

            if ($this->cartModel->addToCart($customerId, $variantId, $qty)) {
                $_SESSION["flash_messages"][] = ["type" => "success", "message" => $variant["product_name"] . " added to your cart."];
            } else {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Could not add item to cart."];
            }
            header("Location: ../../View/Customer/cart.php"); exit;
        }

        if ($action === "update") {
            $cartId = ((int) ($_POST["cart_id"] ?? 0) > 0 ? (int) ($_POST["cart_id"] ?? 0) : 0);
            $qty = filter_var($_POST["quantity"] ?? "", FILTER_VALIDATE_INT);

            if ($cartId === 0 || $qty === false || $qty < 1) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Enter a valid quantity."];
                header("Location: ../../View/Customer/cart.php"); exit;
            }

            // Always read the actual cart row belonging to this customer (do not trust client-sent variant_id)
            $cartItem = $this->cartModel->getCartItemById($cartId, $customerId);
            if (!$cartItem) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Cart item not found."];
                header("Location: ../../View/Customer/cart.php"); exit;
            }

            $variant = $this->productModel->getVariantById((int) $cartItem["variant_id"]);
            if (!$variant || $variant["product_status"] !== "Active" || $variant["category_status"] !== "Active") {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Product is unavailable."];
                header("Location: ../../View/Customer/cart.php"); exit;
            }

            if ($qty > (int) $variant["stock_quantity"]) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Only " . (int) $variant["stock_quantity"] . " item(s) available in stock."];
                header("Location: ../../View/Customer/cart.php"); exit;
            }

            if ($this->cartModel->updateQuantity($cartId, $customerId, $qty)) {
                $_SESSION["flash_messages"][] = ["type" => "success", "message" => "Cart quantity updated."];
            } else {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Could not update cart quantity."];
            }
            header("Location: ../../View/Customer/cart.php"); exit;
        }

        if ($action === "remove") {
            $cartId = ((int) ($_POST["cart_id"] ?? 0) > 0 ? (int) ($_POST["cart_id"] ?? 0) : 0);
            if ($cartId === 0 || !$this->cartModel->getCartItemById($cartId, $customerId)) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Cart item not found."];
            } elseif ($this->cartModel->removeItem($cartId, $customerId)) {
                $_SESSION["flash_messages"][] = ["type" => "success", "message" => "Item removed from cart."];
            } else {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Could not remove item from cart."];
            }
            header("Location: ../../View/Customer/cart.php"); exit;
        }
    }
}

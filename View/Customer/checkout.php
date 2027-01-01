<?php
/**
 * File: View/Customer/checkout.php
 * Purpose: Checkout page matching reference syntax (server-side pricing & CSRF).
 */

require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Customer/CheckoutController.php";
require_once __DIR__ . "/../../Model/UserModel.php";

requireRole(["Customer"]);

$customerId = (int) ($_SESSION["user_id"] ?? 0);
$checkoutController = new CheckoutController();
$summary = $checkoutController->getCheckoutSummary($customerId);

$userModel = new UserModel();
$profile = $userModel->getUserById($customerId);

$error = $_SESSION["CheckoutError"] ?? "";
$old = $_SESSION["CheckoutData"] ?? [];
unset($_SESSION["CheckoutError"]);
unset($_SESSION["CheckoutData"]);

$receiverName = $old["receiver_name"] ?? ($profile["full_name"] ?? "");
$phone = $old["phone"] ?? ($profile["phone"] ?? "");
$shippingAddress = $old["shipping_address"] ?? ($profile["address"] ?? "");
$paymentMethod = $old["payment_method"] ?? "COD";
$transactionRef = $old["transaction_reference"] ?? "";

$pageTitle = "Checkout";
$extraCss = "../../assets/Customer/css/customer.css";
$extraJs = "../../assets/Customer/js/customer.js";
require_once __DIR__ . "/../Shared/Header.php";
?>
<div class="page-header">
    <h1>Checkout</h1>
    <p>Enter your delivery details and choose your payment method.</p>
</div>

<?php if (empty($summary["items"])) { ?>
    <div class="card">
        <div class="empty-state">
            <p>Your cart is empty. Add products before checking out.</p>
            <a class="btn btn-green" href="../../View/Customer/products.php">Browse Products</a>
        </div>
    </div>
<?php } else { ?>
    <div class="card">
        <h2>Shipping &amp; Payment Details</h2>
        <?php if ($error !== "") { ?>
            <div class="alert alert-error"><?php echo htmlspecialchars((string) ($error), ENT_QUOTES, "UTF-8"); ?></div>
        <?php } ?>
        <div id="js-form-error" class="js-error"></div>

        <form method="post" action="../../Controller/Customer/checkoutAction.php" onsubmit="return validateCheckoutForm(this);" novalidate>
            <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
            <div class="form-row">
                <div class="form-group">
                    <label>Receiver Name</label>
                    <input type="text" name="receiver_name" value="<?php echo htmlspecialchars((string) ($receiverName), ENT_QUOTES, "UTF-8"); ?>" maxlength="100" required>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" value="<?php echo htmlspecialchars((string) ($phone), ENT_QUOTES, "UTF-8"); ?>" maxlength="20" required placeholder="01XXXXXXXXX">
                </div>
            </div>

            <div class="form-group">
                <label>Shipping Address</label>
                <textarea name="shipping_address" required><?php echo htmlspecialchars((string) ($shippingAddress), ENT_QUOTES, "UTF-8"); ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Payment Method</label>
                    <select name="payment_method">
                        <?php foreach (["COD", "bKash", "Nagad", "Card", "Bank Transfer"] as $pm) { ?>
                            <option value="<?php echo htmlspecialchars((string) ($pm), ENT_QUOTES, "UTF-8"); ?>" <?php if ($paymentMethod === $pm) { echo "selected"; } ?>>
                                <?php echo htmlspecialchars((string) ($pm), ENT_QUOTES, "UTF-8"); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Transaction Reference (required for non-COD)</label>
                    <input type="text" name="transaction_reference" value="<?php echo htmlspecialchars((string) ($transactionRef), ENT_QUOTES, "UTF-8"); ?>" maxlength="150" placeholder="e.g. TXN123456">
                </div>
            </div>

            <div class="summary-box">
                <h3>Order Summary</h3>
                <?php foreach ($summary["items"] as $item) { ?>
                    <div class="summary-row">
                        <span><?php echo htmlspecialchars((string) ($item["product_name"] . " (" . $item["size"] . "/" . $item["color"] . ") x " . (int) $item["quantity"]), ENT_QUOTES, "UTF-8"); ?></span>
                        <span><?php echo "Tk " . round((float) ($item["line_total"]), 2); ?></span>
                    </div>
                <?php } ?>
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span><?php echo "Tk " . round((float) ($summary["subtotal"]), 2); ?></span>
                </div>
                <div class="summary-row">
                    <span>Delivery Charge</span>
                    <span><?php echo "Tk " . round((float) ($summary["delivery_charge"]), 2); ?></span>
                </div>
                <div class="summary-row summary-total">
                    <span>Grand Total</span>
                    <span><?php echo "Tk " . round((float) ($summary["total"]), 2); ?></span>
                </div>
            </div>

            <p>
                <button type="submit" class="btn">Place Order</button>
                <a class="btn btn-secondary" href="../../View/Customer/cart.php">Back to Cart</a>
            </p>
        </form>
    </div>
<?php } ?>
<?php require_once __DIR__ . "/../Shared/Footer.php"; ?>

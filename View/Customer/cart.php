<?php
/**
 * File: View/Customer/cart.php
 * Purpose: Shopping cart page matching reference syntax.
 */

require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Customer/CartController.php";

requireRole(["Customer"]);

$controller = new CartController();
$customerId = (int) ($_SESSION["user_id"] ?? 0);

$summary = $controller->getCartSummary($customerId);
$items = $summary["items"];

$pageTitle = "Shopping Cart";
$extraCss = "../../assets/Customer/css/customer.css";
require_once __DIR__ . "/../Shared/Header.php";
?>
<div class="page-header">
    <h1>Your Shopping Cart</h1>
    <p>Update item quantities or remove products before placing your order.</p>
</div>

<div class="card">
    <?php if (empty($items)) { ?>
        <div class="empty-state">
            <p>Your shopping cart is empty.</p>
            <a class="btn btn-green" href="../../View/Customer/products.php">Start Shopping</a>
        </div>
    <?php } else { ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Size / Color</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th>Line Total</th>
                        <th>Remove</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item) { ?>
                        <?php $available = (($item["product_status"] ?? "Active") === "Active" && ($item["category_status"] ?? "Active") === "Active"); ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars((string) ($item["product_name"]), ENT_QUOTES, "UTF-8"); ?></strong><br>
                                <?php if (!$available) { ?>
                                    <span class="badge badge-inactive">Unavailable</span>
                                <?php } else { ?>
                                    <span class="text-muted">Stock: <?php echo (int) $item["stock_quantity"]; ?></span>
                                <?php } ?>
                            </td>
                            <td><?php echo htmlspecialchars((string) ($item["size"] . " / " . $item["color"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo "Tk " . round((float) ($item["price"]), 2); ?></td>
                            <td>
                                <?php if ($available) { ?>
                                    <form class="inline-form" method="post" action="../../Controller/Customer/cartAction.php">
                                        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="cart_id" value="<?php echo (int) $item["cart_id"]; ?>">
                                        <input class="qty-input" type="number" name="quantity" min="1" max="<?php echo (int) $item["stock_quantity"]; ?>" value="<?php echo (int) $item["quantity"]; ?>" required>
                                        <button type="submit" class="btn btn-green btn-small">Update</button>
                                    </form>
                                <?php } else { ?>
                                    <span class="text-muted">Remove to checkout</span>
                                <?php } ?>
                            </td>
                            <td class="text-price"><?php echo "Tk " . round((float) ($item["line_total"]), 2); ?></td>
                            <td>
                                <form class="inline-form" method="post" action="../../Controller/Customer/cartAction.php" onsubmit="return confirm('Remove this item from cart?');">
                                    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="cart_id" value="<?php echo (int) $item["cart_id"]; ?>">
                                    <button type="submit" class="btn btn-danger btn-small">Remove</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="summary-box">
            <div class="summary-row">
                <span>Subtotal</span>
                <span><?php echo "Tk " . round((float) ($summary["subtotal"]), 2); ?></span>
            </div>
            <div class="summary-row">
                <span>Delivery Charge</span>
                <span><?php echo "Tk " . round((float) ($summary["delivery_charge"]), 2); ?></span>
            </div>
            <div class="summary-row summary-total">
                <span>Total</span>
                <span><?php echo "Tk " . round((float) ($summary["total"]), 2); ?></span>
            </div>
            <p>
                <a class="btn btn-green" href="../../View/Customer/products.php">Continue Shopping</a>
                <a class="btn" href="../../View/Customer/checkout.php">Proceed to Checkout</a>
            </p>
        </div>
    <?php } ?>
</div>
<?php require_once __DIR__ . "/../Shared/Footer.php"; ?>

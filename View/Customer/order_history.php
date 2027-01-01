<?php
/**
 * File: View/Customer/order_history.php
 * Purpose: Customer order history matching reference syntax.
 */

require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Customer/CustomerOrderController.php";

requireRole(["Customer"]);

$controller = new CustomerOrderController();
$orders = $controller->getCustomerOrders(((int) ($_SESSION["user_id"] ?? 0)));

$pageTitle = "My Order History";
$extraCss = "../../assets/Customer/css/customer.css";
require_once __DIR__ . "/../Shared/Header.php";
?>
<div class="page-header">
    <h1>My Order History</h1>
    <p>View all your placed orders, item details, and delivery updates.</p>
</div>

<?php if (empty($orders)) { ?>
    <div class="card">
        <div class="empty-state">
            <p>You have not placed any orders yet.</p>
            <a class="btn btn-green" href="../../View/Customer/products.php">Browse Products</a>
        </div>
    </div>
<?php } else { ?>
    <?php foreach ($orders as $order) { ?>
        <div class="card">
            <h2>
                Order #<?php echo (int) $order["order_id"]; ?>
                <span class="badge <?php echo htmlspecialchars((string) ((in_array($order["order_status"], ["Active","Delivered","Paid"], true) ? "badge-active" : (in_array($order["order_status"], ["Inactive","Cancelled","Failed","Refunded"], true) ? "badge-inactive" : "badge-warning"))), ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars((string) ($order["order_status"]), ENT_QUOTES, "UTF-8"); ?></span>
            </h2>
            <p class="text-muted">
                Placed on: <?php echo htmlspecialchars((string) ($order["order_date"]), ENT_QUOTES, "UTF-8"); ?> |
                Receiver: <?php echo htmlspecialchars((string) ($order["receiver_name"]), ENT_QUOTES, "UTF-8"); ?> (<?php echo htmlspecialchars((string) ($order["phone"]), ENT_QUOTES, "UTF-8"); ?>) |
                Payment: <?php echo htmlspecialchars((string) ($order["payment_method"] . " - " . $order["payment_status"]), ENT_QUOTES, "UTF-8"); ?>
            </p>
            <p class="text-muted">Shipping Address: <?php echo htmlspecialchars((string) ($order["shipping_address"]), ENT_QUOTES, "UTF-8"); ?></p>

            <?php if (!empty($order["delivery"])) { ?>
                <p>
                    <span class="tag-pink">Delivery Status: <?php echo htmlspecialchars((string) ($order["delivery"]["delivery_status"]), ENT_QUOTES, "UTF-8"); ?></span>
                    <?php if (!empty($order["delivery"]["courier"])) { ?>
                        | Courier: <?php echo htmlspecialchars((string) ($order["delivery"]["courier"]), ENT_QUOTES, "UTF-8"); ?>
                    <?php } ?>
                    <?php if (!empty($order["delivery"]["tracking_number"])) { ?>
                        | Tracking: <?php echo htmlspecialchars((string) ($order["delivery"]["tracking_number"]), ENT_QUOTES, "UTF-8"); ?>
                    <?php } ?>
                </p>
            <?php } ?>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Size / Color</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order["items"] as $item) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars((string) ($item["product_name"]), ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars((string) ($item["size"] . " / " . $item["color"]), ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo (int) $item["quantity"]; ?></td>
                                <td><?php echo "Tk " . round((float) ($item["unit_price"]), 2); ?></td>
                                <td class="text-price"><?php echo "Tk " . round((float) ($item["subtotal"]), 2); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <div class="summary-box">
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span><?php echo "Tk " . round((float) ($order["subtotal"]), 2); ?></span>
                </div>
                <div class="summary-row">
                    <span>Delivery Charge</span>
                    <span><?php echo "Tk " . round((float) ($order["delivery_charge"]), 2); ?></span>
                </div>
                <div class="summary-row summary-total">
                    <span>Total Amount</span>
                    <span><?php echo "Tk " . round((float) ($order["total_amount"]), 2); ?></span>
                </div>
            </div>
        </div>
    <?php } ?>
<?php } ?>
<?php require_once __DIR__ . "/../Shared/Footer.php"; ?>

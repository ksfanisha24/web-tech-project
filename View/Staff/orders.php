<?php
/**
 * File: View/Staff/orders.php
 * Purpose: Staff orders page matching reference syntax.
 */

require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Staff/StaffOrderController.php";

requireRole(["Staff"]);

$controller = new StaffOrderController();

$statusFilter = (isset($_GET["status"]) && is_string($_GET["status"]) ? trim($_GET["status"]) : "");
$orders = $controller->getOrders($statusFilter);

$pageTitle = "Customer Orders";
$extraCss = "../../assets/Staff/css/staff.css";
require_once __DIR__ . "/../Shared/Header.php";
?>
<div class="page-header">
    <h1>Customer Orders</h1>
    <p>Inspect order items and update order status (Pending, Processing, Shipped, Delivered, Cancelled).</p>
</div>

<form class="filter-bar" method="get" action="">
    <label>Filter by Status:</label>
    <select name="status">
        <option value="">All Statuses</option>
        <?php foreach (["Pending", "Processing", "Shipped", "Delivered", "Cancelled"] as $st) { ?>
            <option value="<?php echo htmlspecialchars((string) ($st), ENT_QUOTES, "UTF-8"); ?>" <?php if ($statusFilter === $st) { echo "selected"; } ?>><?php echo htmlspecialchars((string) ($st), ENT_QUOTES, "UTF-8"); ?></option>
        <?php } ?>
    </select>
    <button type="submit" class="btn btn-green">Filter</button>
    <a class="btn btn-secondary" href="../../View/Staff/orders.php">Reset</a>
</form>

<?php if (empty($orders)) { ?>
    <div class="card"><div class="empty-state">No orders found.</div></div>
<?php } else { ?>
    <?php foreach ($orders as $order) { ?>
        <div class="card">
            <h2>
                Order #<?php echo (int) $order["order_id"]; ?>
                <span class="badge <?php echo htmlspecialchars((string) ((in_array($order["order_status"], ["Active","Delivered","Paid"], true) ? "badge-active" : (in_array($order["order_status"], ["Inactive","Cancelled","Failed","Refunded"], true) ? "badge-inactive" : "badge-warning"))), ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars((string) ($order["order_status"]), ENT_QUOTES, "UTF-8"); ?></span>
            </h2>
            <p class="text-muted">
                Customer: <strong><?php echo htmlspecialchars((string) ($order["customer_name"]), ENT_QUOTES, "UTF-8"); ?></strong> |
                Receiver: <?php echo htmlspecialchars((string) ($order["receiver_name"]), ENT_QUOTES, "UTF-8"); ?> (<?php echo htmlspecialchars((string) ($order["phone"]), ENT_QUOTES, "UTF-8"); ?>) |
                Date: <?php echo htmlspecialchars((string) ($order["order_date"]), ENT_QUOTES, "UTF-8"); ?> |
                Total: <strong class="text-price"><?php echo "Tk " . round((float) ($order["total_amount"]), 2); ?></strong>
            </p>
            <p class="text-muted">Shipping Address: <?php echo htmlspecialchars((string) ($order["shipping_address"]), ENT_QUOTES, "UTF-8"); ?></p>

            <?php if (!empty($order["items"])) { ?>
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
                                    <td><?php echo "Tk " . round((float) ($item["subtotal"]), 2); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>

            <p></p>
            <form method="post" action="../../Controller/Staff/orderAction.php" class="status-form-row">
                <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
                <input type="hidden" name="order_id" value="<?php echo (int) $order["order_id"]; ?>">
                <label>Order Status:</label>
                <select name="order_status">
                    <?php foreach (["Pending", "Processing", "Shipped", "Delivered", "Cancelled"] as $st) { ?>
                        <option value="<?php echo htmlspecialchars((string) ($st), ENT_QUOTES, "UTF-8"); ?>" <?php if ($order["order_status"] === $st) { echo "selected"; } ?>><?php echo htmlspecialchars((string) ($st), ENT_QUOTES, "UTF-8"); ?></option>
                    <?php } ?>
                </select>
                <label>Payment Status:</label>
                <select name="payment_status">
                    <?php foreach (["Pending", "Paid", "Failed", "Refunded"] as $ps) { ?>
                        <option value="<?php echo htmlspecialchars((string) ($ps), ENT_QUOTES, "UTF-8"); ?>" <?php if ($order["payment_status"] === $ps) { echo "selected"; } ?>><?php echo htmlspecialchars((string) ($ps), ENT_QUOTES, "UTF-8"); ?></option>
                    <?php } ?>
                </select>
                <button type="submit" class="btn btn-green btn-small">Update Status</button>
                <a class="btn btn-small" href="../../View/Staff/processing_notes.php?order_id=<?php echo htmlspecialchars((string) ((int) $order["order_id"]), ENT_QUOTES, "UTF-8"); ?>">Add Note</a>
            </form>
        </div>
    <?php } ?>
<?php } ?>
<?php require_once __DIR__ . "/../Shared/Footer.php"; ?>

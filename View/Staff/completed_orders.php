<?php
/**
 * File: View/Staff/completed_orders.php
 * Purpose: Completed orders page matching reference syntax.
 */

require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Staff/StaffOrderController.php";

requireRole(["Staff"]);

$controller = new StaffOrderController();
$completedOrders = $controller->getCompletedOrders();

$pageTitle = "Completed Orders";
$extraCss = "../../assets/Staff/css/staff.css";
require_once __DIR__ . "/../Shared/Header.php";
?>
<div class="page-header">
    <h1>Completed Orders</h1>
    <p>List of all customer orders that have been successfully delivered.</p>
</div>

<div class="card">
    <?php if (empty($completedOrders)) { ?>
        <div class="empty-state">No orders have been marked as Delivered yet.</div>
    <?php } else { ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Receiver</th>
                        <th>Phone</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Courier / Tracking</th>
                        <th>Delivered Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($completedOrders as $order) { ?>
                        <tr>
                            <td>#<?php echo (int) $order["order_id"]; ?></td>
                            <td><?php echo htmlspecialchars((string) ($order["customer_name"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo htmlspecialchars((string) ($order["receiver_name"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo htmlspecialchars((string) ($order["phone"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td class="text-price"><?php echo "Tk " . round((float) ($order["total_amount"]), 2); ?></td>
                            <td><?php echo htmlspecialchars((string) ($order["payment_method"] . " (" . $order["payment_status"] . ")"), ENT_QUOTES, "UTF-8"); ?></td>
                            <td>
                                <?php echo htmlspecialchars((string) ($order["courier"] ?? "-"), ENT_QUOTES, "UTF-8"); ?><br>
                                <span class="text-muted"><?php echo htmlspecialchars((string) ($order["tracking_number"] ?? ""), ENT_QUOTES, "UTF-8"); ?></span>
                            </td>
                            <td><?php echo htmlspecialchars((string) ($order["delivery_date"] ?? $order["updated_at"]), ENT_QUOTES, "UTF-8"); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</div>
<?php require_once __DIR__ . "/../Shared/Footer.php"; ?>

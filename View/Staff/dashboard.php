<?php
/**
 * File: View/Staff/dashboard.php
 * Purpose: Staff dashboard matching reference syntax.
 */

require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Staff/StaffDashboardController.php";

requireRole(["Staff"]);

$controller = new StaffDashboardController();
$data = $controller->getDashboardData();
$stats = $data["stats"];
$recentOrders = $data["recentOrders"];

$pageTitle = "Staff Dashboard";
$extraCss = "../../assets/Staff/css/staff.css";
require_once __DIR__ . "/../Shared/Header.php";
?>
<div class="page-header">
    <h1>Staff Dashboard</h1>
    <p>Welcome, <?php echo htmlspecialchars((string) (($_SESSION["full_name"] ?? "")), ENT_QUOTES, "UTF-8"); ?>. Manage customer orders, processing notes, and deliveries.</p>
</div>

<div class="stats-grid">
    <div class="stat-card stat-warning">
        <div class="stat-label">Pending Orders</div>
        <div class="stat-value"><?php echo (int) $stats["pending_orders"]; ?></div>
    </div>
    <div class="stat-card stat-pink">
        <div class="stat-label">Processing</div>
        <div class="stat-value"><?php echo (int) $stats["processing_orders"]; ?></div>
    </div>
    <div class="stat-card stat-deep-pink">
        <div class="stat-label">Shipped</div>
        <div class="stat-value"><?php echo (int) $stats["shipped_orders"]; ?></div>
    </div>
    <div class="stat-card stat-green">
        <div class="stat-label">Delivered</div>
        <div class="stat-value"><?php echo (int) $stats["delivered_orders"]; ?></div>
    </div>
    <div class="stat-card stat-warning">
        <div class="stat-label">Active Deliveries</div>
        <div class="stat-value"><?php echo (int) $stats["active_deliveries"]; ?></div>
    </div>
    <div class="stat-card stat-green">
        <div class="stat-label">Processing Notes</div>
        <div class="stat-value"><?php echo (int) $stats["total_notes"]; ?></div>
    </div>
</div>

<div class="card card-sage">
    <h2>Quick Actions</h2>
    <div class="quick-links">
        <a class="btn" href="../../View/Staff/orders.php">Process Orders</a>
        <a class="btn btn-green" href="../../View/Staff/processing_notes.php">Order Notes</a>
        <a class="btn btn-edit" href="../../View/Staff/delivery.php">Manage Deliveries</a>
        <a class="btn" href="../../View/Staff/completed_orders.php">Completed Orders</a>
    </div>
</div>

<div class="card">
    <h2>Orders Waiting to Be Processed</h2>
    <?php if (empty($recentOrders)) { ?>
        <div class="empty-state">All active orders are completed!</div>
    <?php } else { ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Receiver</th>
                        <th>Phone</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentOrders as $order) { ?>
                        <tr>
                            <td>#<?php echo (int) $order["order_id"]; ?></td>
                            <td><?php echo htmlspecialchars((string) ($order["customer_name"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo htmlspecialchars((string) ($order["receiver_name"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo htmlspecialchars((string) ($order["phone"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td class="text-price"><?php echo "Tk " . round((float) ($order["total_amount"]), 2); ?></td>
                            <td><span class="badge <?php echo htmlspecialchars((string) ((in_array($order["order_status"], ["Active","Delivered","Paid"], true) ? "badge-active" : (in_array($order["order_status"], ["Inactive","Cancelled","Failed","Refunded"], true) ? "badge-inactive" : "badge-warning"))), ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars((string) ($order["order_status"]), ENT_QUOTES, "UTF-8"); ?></span></td>
                            <td><a class="btn btn-green btn-small" href="../../View/Staff/orders.php">Open</a></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</div>
<?php require_once __DIR__ . "/../Shared/Footer.php"; ?>

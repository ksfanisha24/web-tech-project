<?php
/**
 * File: View/Admin/dashboard.php
 * Purpose: Admin dashboard matching reference syntax.
 */

require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Admin/AdminDashboardController.php";

requireRole(["Admin"]);

$controller = new AdminDashboardController();
$data = $controller->getDashboardData();
$stats = $data["stats"];
$recentOrders = $data["recentOrders"];
$pendingUsers = $data["pendingUsers"];

$pageTitle = "Admin Dashboard";
$extraCss = "../../assets/Admin/css/admin.css";
$extraJs = "../../assets/Admin/js/admin.js";
require_once __DIR__ . "/../Shared/Header.php";
?>
<div class="page-header">
    <h1>Admin Dashboard</h1>
    <p>Welcome, <?php echo htmlspecialchars((string) (($_SESSION["full_name"] ?? "")), ENT_QUOTES, "UTF-8"); ?>. Monitor users, products, orders, and system activity.</p>
</div>

<div class="stats-grid">
    <div class="stat-card stat-pink">
        <div class="stat-label">Total Users</div>
        <div class="stat-value"><?php echo (int) $stats["total_users"]; ?></div>
    </div>
    <div class="stat-card stat-warning">
        <div class="stat-label">Pending Approvals</div>
        <div class="stat-value"><?php echo (int) $stats["pending_users"]; ?></div>
    </div>
    <div class="stat-card stat-green">
        <div class="stat-label">Total Products</div>
        <div class="stat-value"><?php echo (int) $stats["total_products"]; ?></div>
    </div>
    <div class="stat-card stat-green">
        <div class="stat-label">Categories</div>
        <div class="stat-value"><?php echo (int) $stats["total_categories"]; ?></div>
    </div>
    <div class="stat-card stat-deep-pink">
        <div class="stat-label">Total Orders</div>
        <div class="stat-value"><?php echo (int) $stats["total_orders"]; ?></div>
    </div>
    <div class="stat-card stat-warning">
        <div class="stat-label">Pending Orders</div>
        <div class="stat-value"><?php echo (int) $stats["pending_orders"]; ?></div>
    </div>
    <div class="stat-card stat-green">
        <div class="stat-label">Delivered Revenue</div>
        <div class="stat-value"><?php echo "Tk " . round((float) ($stats["delivered_revenue"]), 2); ?></div>
    </div>
    <div class="stat-card stat-warning">
        <div class="stat-label">Low Stock Variants</div>
        <div class="stat-value"><?php echo (int) $stats["low_stock"]; ?></div>
    </div>
</div>

<div class="card card-sage">
    <h2>Quick Actions</h2>
    <div class="quick-links">
        <a class="btn" href="../../View/Admin/manage_users.php">Manage Users</a>
        <a class="btn btn-green" href="../../View/Admin/manage_categories.php">Manage Categories</a>
        <a class="btn btn-edit" href="../../View/Admin/manage_products.php">Manage Products</a>
        <a class="btn" href="../../View/Admin/profile.php">My Profile</a>
    </div>
</div>

<div class="card">
    <h2>Pending Account Approvals</h2>
    <?php if (empty($pendingUsers)) { ?>
        <div class="empty-state">No accounts are waiting for approval.</div>
    <?php } else { ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Registered</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pendingUsers as $user) { ?>
                        <tr class="pending-highlight">
                            <td><?php echo htmlspecialchars((string) ($user["full_name"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo htmlspecialchars((string) ($user["email"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td><span class="tag-pink"><?php echo htmlspecialchars((string) ($user["role"]), ENT_QUOTES, "UTF-8"); ?></span></td>
                            <td><?php echo htmlspecialchars((string) ($user["created_at"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td>
                                <form class="inline-form" method="post" action="../../Controller/Admin/userAction.php">
                                    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="return_to" value="dashboard">
                                    <input type="hidden" name="user_id" value="<?php echo (int) $user["user_id"]; ?>">
                                    <input type="hidden" name="account_status" value="Active">
                                    <button type="submit" class="btn btn-green btn-small">Approve</button>
                                </form>
                                <form class="inline-form" method="post" action="../../Controller/Admin/userAction.php">
                                    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="return_to" value="dashboard">
                                    <input type="hidden" name="user_id" value="<?php echo (int) $user["user_id"]; ?>">
                                    <input type="hidden" name="account_status" value="Inactive">
                                    <button type="submit" class="btn btn-danger btn-small">Reject</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</div>

<div class="card">
    <h2>Recent Customer Orders</h2>
    <?php if (empty($recentOrders)) { ?>
        <div class="empty-state">No customer orders yet.</div>
    <?php } else { ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Receiver</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentOrders as $order) { ?>
                        <tr>
                            <td>#<?php echo (int) $order["order_id"]; ?></td>
                            <td><?php echo htmlspecialchars((string) ($order["customer_name"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo htmlspecialchars((string) ($order["receiver_name"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td class="text-price"><?php echo "Tk " . round((float) ($order["total_amount"]), 2); ?></td>
                            <td><?php echo htmlspecialchars((string) ($order["payment_method"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td><span class="badge <?php echo htmlspecialchars((string) ((in_array($order["order_status"], ["Active","Delivered","Paid"], true) ? "badge-active" : (in_array($order["order_status"], ["Inactive","Cancelled","Failed","Refunded"], true) ? "badge-inactive" : "badge-warning"))), ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars((string) ($order["order_status"]), ENT_QUOTES, "UTF-8"); ?></span></td>
                            <td><?php echo htmlspecialchars((string) ($order["order_date"]), ENT_QUOTES, "UTF-8"); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</div>
<?php require_once __DIR__ . "/../Shared/Footer.php"; ?>

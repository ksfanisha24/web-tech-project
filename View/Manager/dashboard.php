<?php
/**
 * File: View/Manager/dashboard.php
 * Purpose: Manager dashboard matching reference syntax.
 */

require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Manager/ManagerDashboardController.php";

requireRole(["Manager"]);

$controller = new ManagerDashboardController();
$data = $controller->getDashboardData();
$stats = $data["stats"];
$lowStockAlerts = $data["lowStockAlerts"];

$pageTitle = "Manager Dashboard";
$extraCss = "../../assets/Manager/css/manager.css";
require_once __DIR__ . "/../Shared/Header.php";
?>
<div class="page-header">
    <h1>Manager Dashboard</h1>
    <p>Welcome, <?php echo htmlspecialchars((string) (($_SESSION["full_name"] ?? "")), ENT_QUOTES, "UTF-8"); ?>. Oversee products, stock quantities, and sales performance.</p>
</div>

<div class="stats-grid">
    <div class="stat-card stat-pink">
        <div class="stat-label">Total Products</div>
        <div class="stat-value"><?php echo (int) $stats["total_products"]; ?></div>
    </div>
    <div class="stat-card stat-green">
        <div class="stat-label">Active Categories</div>
        <div class="stat-value"><?php echo (int) $stats["active_categories"]; ?></div>
    </div>
    <div class="stat-card stat-green">
        <div class="stat-label">Total Stock Units</div>
        <div class="stat-value"><?php echo (int) $stats["total_stock_units"]; ?></div>
    </div>
    <div class="stat-card stat-warning">
        <div class="stat-label">Low Stock Alerts (&lt;= 5)</div>
        <div class="stat-value"><?php echo (int) $stats["low_stock_variants"]; ?></div>
    </div>
    <div class="stat-card stat-deep-pink">
        <div class="stat-label">Total Orders</div>
        <div class="stat-value"><?php echo (int) $stats["total_orders"]; ?></div>
    </div>
    <div class="stat-card stat-green">
        <div class="stat-label">Total Revenue</div>
        <div class="stat-value"><?php echo "Tk " . round((float) ($stats["total_revenue"]), 2); ?></div>
    </div>
</div>

<div class="card card-sage">
    <h2>Quick Actions</h2>
    <div class="quick-links">
        <a class="btn" href="../../View/Manager/inventory.php">Manage Inventory &amp; Products</a>
        <a class="btn btn-green" href="../../View/Admin/manage_categories.php">Manage Categories</a>
        <a class="btn btn-edit" href="../../View/Manager/sales_report.php">View Sales Report</a>
        <a class="btn" href="../../View/Manager/profile.php">My Profile</a>
    </div>
</div>

<div class="card">
    <h2>Low Stock Variants (5 or fewer left)</h2>
    <?php if (empty($lowStockAlerts)) { ?>
        <div class="empty-state">All product variants are well stocked.</div>
    <?php } else { ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Size / Color</th>
                        <th>Price</th>
                        <th>Stock Left</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lowStockAlerts as $item) { ?>
                        <tr class="low-stock-row">
                            <td><?php echo htmlspecialchars((string) ($item["sku"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td><strong><?php echo htmlspecialchars((string) ($item["product_name"]), ENT_QUOTES, "UTF-8"); ?></strong></td>
                            <td><span class="tag-pink"><?php echo htmlspecialchars((string) ($item["category_name"]), ENT_QUOTES, "UTF-8"); ?></span></td>
                            <td><?php echo htmlspecialchars((string) ($item["size"] . " / " . $item["color"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td class="text-price"><?php echo "Tk " . round((float) ($item["price"]), 2); ?></td>
                            <td><span class="badge badge-warning"><?php echo (int) $item["stock_quantity"]; ?></span></td>
                            <td><a class="btn btn-green btn-small" href="../../View/Manager/inventory.php?low=1">Restock</a></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</div>
<?php require_once __DIR__ . "/../Shared/Footer.php"; ?>

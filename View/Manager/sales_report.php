<?php
/**
 * File: View/Manager/sales_report.php
 * Purpose: Manager sales report page matching reference syntax.
 */

require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Manager/SalesReportController.php";

requireRole(["Manager"]);

$controller = new SalesReportController();
$report = $controller->getReport($_GET["start_date"] ?? "", $_GET["end_date"] ?? "");
$summary = $report["summary"];
$byCategory = $report["byCategory"];
$topProducts = $report["topProducts"];
$orders = $report["orders"];

$pageTitle = "Sales Report";
$extraCss = "../../assets/Manager/css/manager.css";
require_once __DIR__ . "/../Shared/Header.php";
?>
<div class="page-header">
    <h1>Sales Report</h1>
    <p>Filter orders by date range to analyze revenue, category sales, and top products.</p>
</div>

<form class="filter-bar" method="get" action="">
    <label>From:</label>
    <input type="date" name="start_date" value="<?php echo htmlspecialchars((string) ($report["startDate"]), ENT_QUOTES, "UTF-8"); ?>">
    <label>To:</label>
    <input type="date" name="end_date" value="<?php echo htmlspecialchars((string) ($report["endDate"]), ENT_QUOTES, "UTF-8"); ?>">
    <button type="submit" class="btn btn-green">Apply Filter</button>
    <a class="btn btn-secondary" href="../../View/Manager/sales_report.php">Reset</a>
</form>

<?php if (!empty($report["dateError"])) { ?>
    <div class="alert alert-error"><?php echo htmlspecialchars((string) ($report["dateError"]), ENT_QUOTES, "UTF-8"); ?></div>
<?php } ?>

<div class="stats-grid">
    <div class="stat-card stat-pink">
        <div class="stat-label">Total Orders</div>
        <div class="stat-value"><?php echo (int) $summary["total_orders"]; ?></div>
    </div>
    <div class="stat-card stat-green">
        <div class="stat-label">Gross Sales (excl. Cancelled)</div>
        <div class="stat-value"><?php echo "Tk " . round((float) ($summary["total_sales"]), 2); ?></div>
    </div>
    <div class="stat-card stat-green">
        <div class="stat-label">Delivered Sales</div>
        <div class="stat-value"><?php echo "Tk " . round((float) ($summary["delivered_sales"]), 2); ?></div>
    </div>
    <div class="stat-card stat-warning">
        <div class="stat-label">Pending Orders</div>
        <div class="stat-value"><?php echo (int) $summary["pending_orders"]; ?></div>
    </div>
    <div class="stat-card stat-deep-pink">
        <div class="stat-label">Cancelled Orders</div>
        <div class="stat-value"><?php echo (int) $summary["cancelled_orders"]; ?></div>
    </div>
</div>

<div class="report-grid">
    <div class="card">
        <h2>Sales by Category</h2>
        <?php if (empty($byCategory)) { ?>
            <div class="empty-state">No sales recorded in this period.</div>
        <?php } else { ?>
            <table>
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Units Sold</th>
                        <th>Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($byCategory as $row) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars((string) ($row["category_name"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo (int) $row["units_sold"]; ?></td>
                            <td class="text-price"><?php echo "Tk " . round((float) ($row["revenue"]), 2); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } ?>
    </div>

    <div class="card">
        <h2>Top Selling Products</h2>
        <?php if (empty($topProducts)) { ?>
            <div class="empty-state">No product sales yet.</div>
        <?php } else { ?>
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Units Sold</th>
                        <th>Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($topProducts as $row) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars((string) ($row["product_name"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo (int) $row["units_sold"]; ?></td>
                            <td class="text-price"><?php echo "Tk " . round((float) ($row["revenue"]), 2); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } ?>
    </div>
</div>

<div class="card">
    <h2>Orders in Selected Period</h2>
    <?php if (empty($orders)) { ?>
        <div class="empty-state">No orders found.</div>
    <?php } else { ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Receiver</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $o) { ?>
                        <tr>
                            <td>#<?php echo (int) $o["order_id"]; ?></td>
                            <td><?php echo htmlspecialchars((string) ($o["customer_name"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo htmlspecialchars((string) ($o["receiver_name"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td class="text-price"><?php echo "Tk " . round((float) ($o["total_amount"]), 2); ?></td>
                            <td><?php echo htmlspecialchars((string) ($o["payment_method"] . " (" . $o["payment_status"] . ")"), ENT_QUOTES, "UTF-8"); ?></td>
                            <td><span class="badge <?php echo htmlspecialchars((string) ((in_array($o["order_status"], ["Active","Delivered","Paid"], true) ? "badge-active" : (in_array($o["order_status"], ["Inactive","Cancelled","Failed","Refunded"], true) ? "badge-inactive" : "badge-warning"))), ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars((string) ($o["order_status"]), ENT_QUOTES, "UTF-8"); ?></span></td>
                            <td><?php echo htmlspecialchars((string) ($o["order_date"]), ENT_QUOTES, "UTF-8"); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</div>
<?php require_once __DIR__ . "/../Shared/Footer.php"; ?>

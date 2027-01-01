<?php
/**
 * File: View/Staff/delivery.php
 * Purpose: Delivery management page matching reference syntax.
 */

require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Staff/DeliveryController.php";

requireRole(["Staff"]);

$controller = new DeliveryController();

$editId = ((int) ($_GET["edit"] ?? 0) > 0 ? (int) ($_GET["edit"] ?? 0) : 0);
$editDelivery = $editId > 0 ? $controller->getDelivery($editId) : null;

$data = $controller->index();
$deliveries = $data["deliveries"];
$availableOrders = $data["availableOrders"];

$pageTitle = "Delivery Management";
$extraCss = "../../assets/Staff/css/staff.css";
$extraJs = "../../assets/Staff/js/staff.js";
require_once __DIR__ . "/../Shared/Header.php";
?>
<div class="page-header">
    <h1>Delivery Management</h1>
    <p>Assign courier details, tracking numbers, and delivery status for customer orders.</p>
</div>

<div class="card">
    <h2><?php echo $editDelivery ? "Update Delivery #" . (int) $editDelivery["delivery_id"] . " (Order #" . (int) $editDelivery["order_id"] . ")" : "Create Delivery Record"; ?></h2>
    <div id="js-form-error" class="js-error"></div>

    <form method="post" action="../../Controller/Staff/deliveryAction.php" onsubmit="return validateDeliveryForm(this);" novalidate>
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="delivery_id" value="<?php echo $editDelivery ? (int) $editDelivery["delivery_id"] : 0; ?>">

        <?php if (!$editDelivery) { ?>
            <div class="form-group">
                <label>Select Order</label>
                <select name="order_id" required>
                    <option value="">Choose an order without a delivery record</option>
                    <?php foreach ($availableOrders as $o) { ?>
                        <option value="<?php echo (int) $o["order_id"]; ?>">
                            Order #<?php echo (int) $o["order_id"]; ?> - <?php echo htmlspecialchars((string) ($o["receiver_name"]), ENT_QUOTES, "UTF-8"); ?> (<?php echo htmlspecialchars((string) ($o["order_status"]), ENT_QUOTES, "UTF-8"); ?>)
                        </option>
                    <?php } ?>
                </select>
            </div>
        <?php } ?>

        <div class="form-row">
            <div class="form-group">
                <label>Courier Name</label>
                <input type="text" name="courier" value="<?php echo htmlspecialchars((string) ($editDelivery["courier"] ?? ""), ENT_QUOTES, "UTF-8"); ?>" placeholder="e.g. Steadfast / Pathao / RedX">
            </div>
            <div class="form-group">
                <label>Tracking Number</label>
                <input type="text" name="tracking_number" value="<?php echo htmlspecialchars((string) ($editDelivery["tracking_number"] ?? ""), ENT_QUOTES, "UTF-8"); ?>">
            </div>
            <div class="form-group">
                <label>Delivery Status</label>
                <select name="delivery_status">
                    <?php foreach (["Pending", "Out for Delivery", "Delivered", "Failed"] as $ds) { ?>
                        <option value="<?php echo htmlspecialchars((string) ($ds), ENT_QUOTES, "UTF-8"); ?>" <?php if (($editDelivery["delivery_status"] ?? "Pending") === $ds) { echo "selected"; } ?>>
                            <?php echo htmlspecialchars((string) ($ds), ENT_QUOTES, "UTF-8"); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group">
                <label>Delivery Date/Time</label>
                <input type="datetime-local" name="delivery_date" value="<?php echo !empty($editDelivery["delivery_date"]) ? htmlspecialchars((string) (str_replace(" ", "T", substr($editDelivery["delivery_date"], 0, 16))), ENT_QUOTES, "UTF-8") : ""; ?>">
            </div>
        </div>

        <div class="form-group">
            <label>Delivery Address</label>
            <textarea name="delivery_address" required><?php echo htmlspecialchars((string) ($editDelivery["delivery_address"] ?? ""), ENT_QUOTES, "UTF-8"); ?></textarea>
        </div>

        <div class="form-group">
            <label>Delivery Notes</label>
            <textarea name="notes"><?php echo htmlspecialchars((string) ($editDelivery["notes"] ?? ""), ENT_QUOTES, "UTF-8"); ?></textarea>
        </div>

        <button type="submit" class="btn btn-green"><?php echo $editDelivery ? "Update Delivery" : "Save Delivery"; ?></button>
        <?php if ($editDelivery) { ?>
            <a class="btn btn-secondary" href="../../View/Staff/delivery.php">Cancel Edit</a>
        <?php } ?>
    </form>
</div>

<div class="card">
    <h2>Delivery Records</h2>
    <?php if (empty($deliveries)) { ?>
        <div class="empty-state">No delivery records created yet.</div>
    <?php } else { ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Order</th>
                        <th>Receiver</th>
                        <th>Address</th>
                        <th>Courier / Tracking</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($deliveries as $d) { ?>
                        <tr>
                            <td><?php echo (int) $d["delivery_id"]; ?></td>
                            <td>#<?php echo (int) $d["order_id"]; ?></td>
                            <td><?php echo htmlspecialchars((string) ($d["receiver_name"]), ENT_QUOTES, "UTF-8"); ?><br><span class="text-muted"><?php echo htmlspecialchars((string) ($d["phone"]), ENT_QUOTES, "UTF-8"); ?></span></td>
                            <td><?php echo htmlspecialchars((string) ($d["delivery_address"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td>
                                <?php echo htmlspecialchars((string) ($d["courier"] ?? "-"), ENT_QUOTES, "UTF-8"); ?><br>
                                <span class="text-muted"><?php echo htmlspecialchars((string) ($d["tracking_number"] ?? ""), ENT_QUOTES, "UTF-8"); ?></span>
                            </td>
                            <td><span class="badge <?php echo htmlspecialchars((string) ((in_array($d["delivery_status"], ["Active","Delivered","Paid"], true) ? "badge-active" : (in_array($d["delivery_status"], ["Inactive","Cancelled","Failed","Refunded"], true) ? "badge-inactive" : "badge-warning"))), ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars((string) ($d["delivery_status"]), ENT_QUOTES, "UTF-8"); ?></span></td>
                            <td><?php echo htmlspecialchars((string) ($d["delivery_date"] ?? "-"), ENT_QUOTES, "UTF-8"); ?></td>
                            <td><a class="btn btn-edit btn-small" href="../../View/Staff/delivery.php?edit=<?php echo htmlspecialchars((string) ((int) $d["delivery_id"]), ENT_QUOTES, "UTF-8"); ?>">Edit</a></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</div>
<?php require_once __DIR__ . "/../Shared/Footer.php"; ?>

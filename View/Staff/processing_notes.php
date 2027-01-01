<?php
/**
 * File: View/Staff/processing_notes.php
 * Purpose: Order processing notes page matching reference syntax.
 */

require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Staff/OrderNoteController.php";

requireRole(["Staff"]);

$controller = new OrderNoteController();

$orderIdFilter = ((int) ($_GET["order_id"] ?? 0) > 0 ? (int) ($_GET["order_id"] ?? 0) : 0);
$data = $controller->index($orderIdFilter);
$orders = $data["orders"];
$notes = $data["notes"];

$pageTitle = "Order Processing Notes";
$extraCss = "../../assets/Staff/css/staff.css";
$extraJs = "../../assets/Staff/js/staff.js";
require_once __DIR__ . "/../Shared/Header.php";
?>
<div class="page-header">
    <h1>Order Processing Notes</h1>
    <p>Add internal notes for order packing, verification, or remove incorrect notes.</p>
</div>

<div class="card">
    <h2>Add Processing Note</h2>
    <div id="js-form-error" class="js-error"></div>

    <form method="post" action="../../Controller/Staff/noteAction.php" onsubmit="return validateNoteForm(this);" novalidate>
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
        <input type="hidden" name="action" value="add">
        <div class="form-group">
            <label>Order</label>
            <select name="order_id" required>
                <option value="">Select Order</option>
                <?php foreach ($orders as $o) { ?>
                    <option value="<?php echo (int) $o["order_id"]; ?>" <?php if ($orderIdFilter === (int) $o["order_id"]) { echo "selected"; } ?>>
                        Order #<?php echo (int) $o["order_id"]; ?> - <?php echo htmlspecialchars((string) ($o["receiver_name"]), ENT_QUOTES, "UTF-8"); ?> (<?php echo htmlspecialchars((string) ($o["order_status"]), ENT_QUOTES, "UTF-8"); ?>)
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="form-group">
            <label>Note Text</label>
            <textarea name="note_text" required placeholder="e.g. Packed in pink gift wrap, awaiting pickup..."></textarea>
        </div>
        <button type="submit" class="btn btn-green">Add Note</button>
    </form>
</div>

<div class="card">
    <h2>Saved Notes</h2>
    <form class="filter-bar" method="get" action="">
        <label>Filter by Order:</label>
        <select name="order_id">
            <option value="0">All Orders</option>
            <?php foreach ($orders as $o) { ?>
                <option value="<?php echo (int) $o["order_id"]; ?>" <?php if ($orderIdFilter === (int) $o["order_id"]) { echo "selected"; } ?>>
                    Order #<?php echo (int) $o["order_id"]; ?> - <?php echo htmlspecialchars((string) ($o["receiver_name"]), ENT_QUOTES, "UTF-8"); ?>
                </option>
            <?php } ?>
        </select>
        <button type="submit" class="btn btn-green">Filter</button>
        <a class="btn btn-secondary" href="../../View/Staff/processing_notes.php">Reset</a>
    </form>

    <?php if (empty($notes)) { ?>
        <div class="empty-state">No processing notes recorded yet.</div>
    <?php } else { ?>
        <?php foreach ($notes as $note) { ?>
            <div class="note-card">
                <div class="note-meta">
                    <strong>Order #<?php echo (int) $note["order_id"]; ?></strong> (<?php echo htmlspecialchars((string) ($note["receiver_name"]), ENT_QUOTES, "UTF-8"); ?>)
                    &mdash; Added by <?php echo htmlspecialchars((string) ($note["staff_name"] ?? "Staff"), ENT_QUOTES, "UTF-8"); ?> on <?php echo htmlspecialchars((string) ($note["created_at"]), ENT_QUOTES, "UTF-8"); ?>
                    <span class="badge <?php echo htmlspecialchars((string) ((in_array($note["order_status"], ["Active","Delivered","Paid"], true) ? "badge-active" : (in_array($note["order_status"], ["Inactive","Cancelled","Failed","Refunded"], true) ? "badge-inactive" : "badge-warning"))), ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars((string) ($note["order_status"]), ENT_QUOTES, "UTF-8"); ?></span>
                </div>
                <p><?php echo htmlspecialchars((string) ($note["note_text"]), ENT_QUOTES, "UTF-8"); ?></p>
                <form class="inline-form" method="post" action="../../Controller/Staff/noteAction.php" onsubmit="return confirm('Delete this processing note?');">
                    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="note_id" value="<?php echo (int) $note["note_id"]; ?>">
                    <button type="submit" class="btn btn-danger btn-small">Delete Note</button>
                </form>
            </div>
        <?php } ?>
    <?php } ?>
</div>
<?php require_once __DIR__ . "/../Shared/Footer.php"; ?>

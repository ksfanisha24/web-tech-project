<?php
/**
 * File: View/Admin/manage_categories.php
 * Purpose: Admin/Manager category management matching reference syntax.
 */

require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Admin/CategoryController.php";

requireRole(["Admin", "Manager"]);

$controller = new CategoryController();

$editId = ((int) ($_GET["edit"] ?? 0) > 0 ? (int) ($_GET["edit"] ?? 0) : 0);
$editCategory = $editId > 0 ? $controller->getCategory($editId) : null;
$categories = $controller->index();

$pageTitle = "Manage Categories";
$extraCss = "../../assets/Admin/css/admin.css";
$extraJs = "../../assets/Admin/js/admin.js";
require_once __DIR__ . "/../Shared/Header.php";
?>
<div class="page-header">
    <h1>Manage Categories</h1>
    <p>Add, update, or remove clothing product categories.</p>
</div>

<div class="card">
    <h2><?php echo $editCategory ? "Edit Category #" . (int) $editCategory["category_id"] : "Add New Category"; ?></h2>
    <div id="js-form-error" class="js-error"></div>

    <form method="post" action="../../Controller/Admin/categoryAction.php" onsubmit="return validateCategoryForm(this);" novalidate>
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="category_id" value="<?php echo $editCategory ? (int) $editCategory["category_id"] : 0; ?>">

        <div class="form-row">
            <div class="form-group">
                <label>Category Name</label>
                <input type="text" name="category_name" value="<?php echo htmlspecialchars((string) ($editCategory["category_name"] ?? ""), ENT_QUOTES, "UTF-8"); ?>" maxlength="100" required>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="category_status">
                    <option value="Active" <?php if (($editCategory["category_status"] ?? "Active") === "Active") { echo "selected"; } ?>>Active</option>
                    <option value="Inactive" <?php if (($editCategory["category_status"] ?? "") === "Inactive") { echo "selected"; } ?>>Inactive</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description"><?php echo htmlspecialchars((string) ($editCategory["description"] ?? ""), ENT_QUOTES, "UTF-8"); ?></textarea>
        </div>

        <button type="submit" class="btn btn-green"><?php echo $editCategory ? "Update Category" : "Add Category"; ?></button>
        <?php if ($editCategory) { ?>
            <a class="btn btn-secondary" href="../../View/Admin/manage_categories.php">Cancel Edit</a>
        <?php } ?>
    </form>
</div>

<div class="card">
    <h2>All Categories</h2>
    <?php if (empty($categories)) { ?>
        <div class="empty-state">No categories found.</div>
    <?php } else { ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category Name</th>
                        <th>Description</th>
                        <th>Products</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat) { ?>
                        <tr>
                            <td><?php echo (int) $cat["category_id"]; ?></td>
                            <td><strong><?php echo htmlspecialchars((string) ($cat["category_name"]), ENT_QUOTES, "UTF-8"); ?></strong></td>
                            <td><?php echo htmlspecialchars((string) ($cat["description"] ?? "-"), ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo (int) $cat["product_count"]; ?></td>
                            <td><span class="badge <?php echo htmlspecialchars((string) ((in_array($cat["category_status"], ["Active","Delivered","Paid"], true) ? "badge-active" : (in_array($cat["category_status"], ["Inactive","Cancelled","Failed","Refunded"], true) ? "badge-inactive" : "badge-warning"))), ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars((string) ($cat["category_status"]), ENT_QUOTES, "UTF-8"); ?></span></td>
                            <td>
                                <a class="btn btn-edit btn-small" href="../../View/Admin/manage_categories.php?edit=<?php echo htmlspecialchars((string) ((int) $cat["category_id"]), ENT_QUOTES, "UTF-8"); ?>">Edit</a>
                                <form class="inline-form" method="post" action="../../Controller/Admin/categoryAction.php" onsubmit="return confirm('Delete this category?');">
                                    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="category_id" value="<?php echo (int) $cat["category_id"]; ?>">
                                    <button type="submit" class="btn btn-danger btn-small">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</div>
<?php require_once __DIR__ . "/../Shared/Footer.php"; ?>

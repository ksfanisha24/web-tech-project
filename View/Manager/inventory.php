<?php
/**
 * File: View/Manager/inventory.php
 * Purpose: Manager inventory and product management matching reference syntax.
 */

require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Manager/InventoryController.php";

requireRole(["Manager"]);

$controller = new InventoryController();

$categoryFilter = ((int) ($_GET["category"] ?? 0) > 0 ? (int) ($_GET["category"] ?? 0) : 0);
$sizeFilter = (isset($_GET["size"]) && is_string($_GET["size"]) ? trim($_GET["size"]) : "");
$search = (isset($_GET["q"]) && is_string($_GET["q"]) ? trim($_GET["q"]) : "");
$lowStockOnly = isset($_GET["low"]) && $_GET["low"] === "1";

$data = $controller->index($categoryFilter, $search, $lowStockOnly, $sizeFilter);
$categories = $data["categories"];
$products = $data["products"];
$variants = $data["variants"];

$pageTitle = "Inventory Management";
$extraCss = "../../assets/Manager/css/manager.css";
$extraJs = "../../assets/Manager/js/manager.js";
require_once __DIR__ . "/../Shared/Header.php";
?>
<div class="page-header">
    <h1>Inventory &amp; Product Management</h1>
    <p>Add new clothing products, add size/color variants, edit prices, and update available stock.</p>
</div>

<div class="card">
    <h2>Add New Product</h2>
    <div id="js-form-error" class="js-error"></div>

    <form method="post" action="../../Controller/Manager/inventoryAction.php" enctype="multipart/form-data" onsubmit="return validateManagerProductForm(this);" novalidate>
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
        <input type="hidden" name="action" value="add_product">
        <div class="form-row">
            <div class="form-group">
                <label>Product Name</label>
                <input type="text" name="product_name" maxlength="150" required>
            </div>
            <div class="form-group">
                <label>Category</label>
                <select name="category_id" required>
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $cat) { ?>
                        <option value="<?php echo (int) $cat["category_id"]; ?>"><?php echo htmlspecialchars((string) ($cat["category_name"]), ENT_QUOTES, "UTF-8"); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group">
                <label>Price (Tk)</label>
                <input type="number" step="0.01" min="0" name="price" required>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="product_status">
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Initial SKU (optional)</label>
                <input type="text" name="sku" placeholder="e.g. TOP-SAGE-M">
            </div>
            <div class="form-group">
                <label>Size</label>
                <select name="size">
                    <?php foreach (["S", "M", "L", "XL", "XXL", "XXXL", "Free Size"] as $sz) { ?>
                        <option value="<?php echo htmlspecialchars((string) ($sz), ENT_QUOTES, "UTF-8"); ?>" <?php if ($sz === "M") { echo "selected"; } ?>><?php echo htmlspecialchars((string) ($sz), ENT_QUOTES, "UTF-8"); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group">
                <label>Color</label>
                <input type="text" name="color" value="Sage Green">
            </div>
            <div class="form-group">
                <label>Initial Stock</label>
                <input type="number" min="0" name="stock_quantity" value="10">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Upload Product Image (JPG, PNG, WEBP, max 2 MB)</label>
                <input type="file" name="product_image" accept="image/jpeg,image/png,image/webp" onchange="previewImageFile(this, 'manager-img-preview');">
                <img id="manager-img-preview" class="upload-preview" src="" alt="Preview" style="display:none;">
            </div>
            <div class="form-group">
                <label>Or Image URL (optional)</label>
                <input type="text" name="image_url" placeholder="https://...">
            </div>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description"></textarea>
        </div>
        <button type="submit" class="btn btn-green">Add Product</button>
        <a class="btn" href="../../View/Admin/manage_categories.php">Manage Categories</a>
    </form>
</div>

<div class="card">
    <h2>Add Size / Color Variant to Existing Product</h2>
    <form method="post" action="../../Controller/Manager/inventoryAction.php">
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
        <input type="hidden" name="action" value="add_variant">
        <div class="form-row">
            <div class="form-group">
                <label>Product</label>
                <select name="product_id" required>
                    <option value="">Select Product</option>
                    <?php foreach ($products as $p) { ?>
                        <option value="<?php echo (int) $p["product_id"]; ?>"><?php echo htmlspecialchars((string) ($p["product_name"]), ENT_QUOTES, "UTF-8"); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group">
                <label>SKU (unique)</label>
                <input type="text" name="sku" required placeholder="e.g. DRS-ROSE-L">
            </div>
            <div class="form-group">
                <label>Size</label>
                <select name="size" required>
                    <?php foreach (["S", "M", "L", "XL", "XXL", "XXXL", "Free Size"] as $sz) { ?>
                        <option value="<?php echo htmlspecialchars((string) ($sz), ENT_QUOTES, "UTF-8"); ?>" <?php if ($sz === "M") { echo "selected"; } ?>><?php echo htmlspecialchars((string) ($sz), ENT_QUOTES, "UTF-8"); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group">
                <label>Color</label>
                <input type="text" name="color" value="Blush Pink" required>
            </div>
            <div class="form-group">
                <label>Stock</label>
                <input type="number" min="0" name="stock_quantity" value="10" required>
            </div>
        </div>
        <button type="submit" class="btn">Add Variant</button>
    </form>
</div>

<div class="card">
    <h2>Product Prices &amp; Status</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Sizes</th>
                    <th>Total Stock</th>
                    <th>Update Price &amp; Status</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p) { ?>
                    <tr>
                        <td><?php echo (int) $p["product_id"]; ?></td>
                        <td>
                            <?php if (!empty($p["image_url"])) { ?>
                                <img class="table-thumb" src="<?php echo htmlspecialchars((string) ((strpos($p["image_url"], "http") === 0 ? $p["image_url"] : "../../" . (substr($p["image_url"], 0, 1) === "/" ? substr($p["image_url"], 1) : $p["image_url"]))), ENT_QUOTES, "UTF-8"); ?>" alt="<?php echo htmlspecialchars((string) ($p["product_name"]), ENT_QUOTES, "UTF-8"); ?>">
                            <?php } else { ?>
                                <div class="table-thumb-empty">No Img</div>
                            <?php } ?>
                        </td>
                        <td><strong><?php echo htmlspecialchars((string) ($p["product_name"]), ENT_QUOTES, "UTF-8"); ?></strong></td>
                        <td><span class="tag-pink"><?php echo htmlspecialchars((string) ($p["category_name"]), ENT_QUOTES, "UTF-8"); ?></span></td>
                        <td><span class="text-muted"><?php echo htmlspecialchars((string) ($p["sizes_list"] ?? "-"), ENT_QUOTES, "UTF-8"); ?></span></td>
                        <td><?php echo (int) $p["total_stock"]; ?></td>
                        <td>
                            <form class="inline-form" method="post" action="../../Controller/Manager/inventoryAction.php">
                                <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
                                <input type="hidden" name="action" value="update_product_price">
                                <input type="hidden" name="product_id" value="<?php echo (int) $p["product_id"]; ?>">
                                <input class="stock-input" type="number" step="0.01" min="0" name="price" value="<?php echo htmlspecialchars((string) ($p["price"]), ENT_QUOTES, "UTF-8"); ?>" required>
                                <select name="product_status">
                                    <option value="Active" <?php if ($p["product_status"] === "Active") { echo "selected"; } ?>>Active</option>
                                    <option value="Inactive" <?php if ($p["product_status"] === "Inactive") { echo "selected"; } ?>>Inactive</option>
                                </select>
                                <button type="submit" class="btn btn-edit btn-small">Save</button>
                            </form>
                        </td>
                        <td>
                            <form class="inline-form" method="post" action="../../Controller/Manager/inventoryAction.php" onsubmit="return confirm('Delete or deactivate this product?');">
                                <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
                                <input type="hidden" name="action" value="delete_product">
                                <input type="hidden" name="product_id" value="<?php echo (int) $p["product_id"]; ?>">
                                <button type="submit" class="btn btn-danger btn-small">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <h2>Variant Stock List</h2>
    <form class="filter-bar" method="get" action="">
        <input type="text" name="q" placeholder="Search product, SKU, or color" value="<?php echo htmlspecialchars((string) ($search), ENT_QUOTES, "UTF-8"); ?>">
        <select name="category">
            <option value="">All Categories</option>
            <?php foreach ($categories as $cat) { ?>
                <option value="<?php echo (int) $cat["category_id"]; ?>" <?php if ($categoryFilter === (int) $cat["category_id"]) { echo "selected"; } ?>>
                    <?php echo htmlspecialchars((string) ($cat["category_name"]), ENT_QUOTES, "UTF-8"); ?>
                </option>
            <?php } ?>
        </select>
        <select name="size">
            <option value="">All Sizes</option>
            <?php foreach (["S", "M", "L", "XL", "XXL", "XXXL", "Free Size"] as $sz) { ?>
                <option value="<?php echo htmlspecialchars((string) ($sz), ENT_QUOTES, "UTF-8"); ?>" <?php if ($sizeFilter === $sz) { echo "selected"; } ?>><?php echo htmlspecialchars((string) ($sz), ENT_QUOTES, "UTF-8"); ?></option>
            <?php } ?>
        </select>
        <label><input type="checkbox" name="low" value="1" <?php if ($lowStockOnly) { echo "checked"; } ?>> Low stock only (&lt;= 5)</label>
        <button type="submit" class="btn btn-green">Filter</button>
        <a class="btn btn-secondary" href="../../View/Manager/inventory.php">Reset</a>
    </form>

    <?php if (empty($variants)) { ?>
        <div class="empty-state">No inventory variants found.</div>
    <?php } else { ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Size</th>
                        <th>Color</th>
                        <th>Stock Status</th>
                        <th>Update Stock</th>
                        <th>Remove</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($variants as $v) { ?>
                        <tr class="<?php echo (int) $v["stock_quantity"] <= 5 ? "low-stock-row" : ""; ?>">
                            <td><?php echo htmlspecialchars((string) ($v["sku"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td><strong><?php echo htmlspecialchars((string) ($v["product_name"]), ENT_QUOTES, "UTF-8"); ?></strong></td>
                            <td><?php echo htmlspecialchars((string) ($v["category_name"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo htmlspecialchars((string) ($v["size"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo htmlspecialchars((string) ($v["color"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td>
                                <?php if ((int) $v["stock_quantity"] === 0) { ?>
                                    <span class="badge badge-inactive">Out of Stock</span>
                                <?php } elseif ((int) $v["stock_quantity"] <= 5) { ?>
                                    <span class="badge badge-warning">Low (<?php echo (int) $v["stock_quantity"]; ?>)</span>
                                <?php } else { ?>
                                    <span class="badge badge-active">In Stock (<?php echo (int) $v["stock_quantity"]; ?>)</span>
                                <?php } ?>
                            </td>
                            <td>
                                <form class="inline-form" method="post" action="../../Controller/Manager/inventoryAction.php" onsubmit="return validateStockForm(this);">
                                    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
                                    <input type="hidden" name="action" value="update_stock">
                                    <input type="hidden" name="variant_id" value="<?php echo (int) $v["variant_id"]; ?>">
                                    <input class="stock-input" type="number" min="0" name="stock_quantity" value="<?php echo (int) $v["stock_quantity"]; ?>" required>
                                    <button type="submit" class="btn btn-green btn-small">Update</button>
                                </form>
                            </td>
                            <td>
                                <form class="inline-form" method="post" action="../../Controller/Manager/inventoryAction.php" onsubmit="return confirm('Delete this variant?');">
                                    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
                                    <input type="hidden" name="action" value="delete_variant">
                                    <input type="hidden" name="variant_id" value="<?php echo (int) $v["variant_id"]; ?>">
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

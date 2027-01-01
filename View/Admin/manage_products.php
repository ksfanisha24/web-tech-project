<?php
/**
 * File: View/Admin/manage_products.php
 * Purpose: Admin product management page matching reference syntax.
 */

require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Admin/ProductController.php";

requireRole(["Admin"]);

$controller = new ProductController();

$search = (isset($_GET["q"]) && is_string($_GET["q"]) ? trim($_GET["q"]) : "");
$categoryFilter = ((int) ($_GET["category"] ?? 0) > 0 ? (int) ($_GET["category"] ?? 0) : 0);
$editId = ((int) ($_GET["edit"] ?? 0) > 0 ? (int) ($_GET["edit"] ?? 0) : 0);

$data = $controller->index($search, $categoryFilter);
$products = $data["products"];
$categories = $data["categories"];
$editProduct = $editId > 0 ? $controller->getProduct($editId) : null;

$pageTitle = "Manage Products";
$extraCss = "../../assets/Admin/css/admin.css";
$extraJs = "../../assets/Admin/js/admin.js";
require_once __DIR__ . "/../Shared/Header.php";
?>
<div class="page-header">
    <h1>Manage Products</h1>
    <p>Add new clothing items, update product details and prices, or deactivate/delete products.</p>
</div>

<div class="card">
    <h2><?php echo $editProduct ? "Edit Product #" . (int) $editProduct["product_id"] : "Add New Product"; ?></h2>
    <div id="js-form-error" class="js-error"></div>

    <form method="post" action="../../Controller/Admin/productAction.php" enctype="multipart/form-data" onsubmit="return validateProductForm(this);" novalidate>
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="product_id" value="<?php echo $editProduct ? (int) $editProduct["product_id"] : 0; ?>">

        <div class="form-row">
            <div class="form-group">
                <label>Product Name</label>
                <input type="text" name="product_name" value="<?php echo htmlspecialchars((string) ($editProduct["product_name"] ?? ""), ENT_QUOTES, "UTF-8"); ?>" maxlength="150" required>
            </div>
            <div class="form-group">
                <label>Category</label>
                <select name="category_id" required>
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $cat) { ?>
                        <option value="<?php echo (int) $cat["category_id"]; ?>" <?php if ((int) ($editProduct["category_id"] ?? 0) === (int) $cat["category_id"]) { echo "selected"; } ?>>
                            <?php echo htmlspecialchars((string) ($cat["category_name"]), ENT_QUOTES, "UTF-8"); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group">
                <label>Price (Tk)</label>
                <input type="number" step="0.01" min="0" name="price" value="<?php echo htmlspecialchars((string) ($editProduct["price"] ?? ""), ENT_QUOTES, "UTF-8"); ?>" required>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="product_status">
                    <option value="Active" <?php if (($editProduct["product_status"] ?? "Active") === "Active") { echo "selected"; } ?>>Active</option>
                    <option value="Inactive" <?php if (($editProduct["product_status"] ?? "") === "Inactive") { echo "selected"; } ?>>Inactive</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Upload Product Image (JPG, PNG, WEBP, max 2 MB)</label>
                <input type="file" name="product_image" accept="image/jpeg,image/png,image/webp" onchange="previewImageFile(this, 'admin-img-preview');">
                <?php if (!empty($editProduct["image_url"])) { ?>
                    <img id="admin-img-preview" class="upload-preview" src="<?php echo htmlspecialchars((string) ((strpos($editProduct["image_url"], "http") === 0 ? $editProduct["image_url"] : "../../" . (substr($editProduct["image_url"], 0, 1) === "/" ? substr($editProduct["image_url"], 1) : $editProduct["image_url"]))), ENT_QUOTES, "UTF-8"); ?>" alt="Current Image">
                <?php } else { ?>
                    <img id="admin-img-preview" class="upload-preview" src="" alt="Preview" style="display:none;">
                <?php } ?>
            </div>
            <div class="form-group">
                <label>Or Image URL (optional)</label>
                <input type="text" name="image_url" value="<?php echo htmlspecialchars((string) ($editProduct["image_url"] ?? ""), ENT_QUOTES, "UTF-8"); ?>" placeholder="https://example.com/image.jpg">
            </div>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description"><?php echo htmlspecialchars((string) ($editProduct["description"] ?? ""), ENT_QUOTES, "UTF-8"); ?></textarea>
        </div>

        <?php if (!$editProduct) { ?>
            <div class="variant-box">
                <p class="text-muted"><strong>Initial Variant (optional — more sizes/colors can be added in Manager Inventory)</strong></p>
                <div class="form-row">
                    <div class="form-group">
                        <label>SKU (auto if blank)</label>
                        <input type="text" name="sku" placeholder="e.g. DRESS-PINK-M">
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
                        <input type="text" name="color" value="Blush Pink">
                    </div>
                    <div class="form-group">
                        <label>Initial Stock</label>
                        <input type="number" min="0" name="stock_quantity" value="10">
                    </div>
                </div>
            </div>
        <?php } ?>

        <p>
            <button type="submit" class="btn btn-green"><?php echo $editProduct ? "Update Product" : "Add Product"; ?></button>
            <?php if ($editProduct) { ?>
                <a class="btn btn-secondary" href="../../View/Admin/manage_products.php">Cancel Edit</a>
            <?php } ?>
        </p>
    </form>
</div>

<div class="card">
    <h2>Product List</h2>
    <form class="filter-bar" method="get" action="">
        <input type="text" name="q" placeholder="Search product name" value="<?php echo htmlspecialchars((string) ($search), ENT_QUOTES, "UTF-8"); ?>">
        <select name="category">
            <option value="">All Categories</option>
            <?php foreach ($categories as $cat) { ?>
                <option value="<?php echo (int) $cat["category_id"]; ?>" <?php if ($categoryFilter === (int) $cat["category_id"]) { echo "selected"; } ?>>
                    <?php echo htmlspecialchars((string) ($cat["category_name"]), ENT_QUOTES, "UTF-8"); ?>
                </option>
            <?php } ?>
        </select>
        <button type="submit" class="btn btn-green">Filter</button>
        <a class="btn btn-secondary" href="../../View/Admin/manage_products.php">Reset</a>
    </form>

    <?php if (empty($products)) { ?>
        <div class="empty-state">No products found.</div>
    <?php } else { ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Sizes</th>
                        <th>Variants</th>
                        <th>Total Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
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
                            <td class="text-price"><?php echo "Tk " . round((float) ($p["price"]), 2); ?></td>
                            <td><span class="text-muted"><?php echo htmlspecialchars((string) ($p["sizes_list"] ?? "-"), ENT_QUOTES, "UTF-8"); ?></span></td>
                            <td><?php echo (int) $p["variant_count"]; ?></td>
                            <td>
                                <?php if ((int) $p["total_stock"] <= 5) { ?>
                                    <span class="badge badge-warning"><?php echo (int) $p["total_stock"]; ?></span>
                                <?php } else { ?>
                                    <?php echo (int) $p["total_stock"]; ?>
                                <?php } ?>
                            </td>
                            <td><span class="badge <?php echo htmlspecialchars((string) ((in_array($p["product_status"], ["Active","Delivered","Paid"], true) ? "badge-active" : (in_array($p["product_status"], ["Inactive","Cancelled","Failed","Refunded"], true) ? "badge-inactive" : "badge-warning"))), ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars((string) ($p["product_status"]), ENT_QUOTES, "UTF-8"); ?></span></td>
                            <td>
                                <a class="btn btn-edit btn-small" href="../../View/Admin/manage_products.php?edit=<?php echo htmlspecialchars((string) ((int) $p["product_id"]), ENT_QUOTES, "UTF-8"); ?>">Edit</a>
                                <form class="inline-form" method="post" action="../../Controller/Admin/productAction.php" onsubmit="return confirm('Delete or deactivate this product?');">
                                    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="product_id" value="<?php echo (int) $p["product_id"]; ?>">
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

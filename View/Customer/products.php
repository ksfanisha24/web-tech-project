<?php
/**
 * File: View/Customer/products.php
 * Purpose: Browse and search products with live AJAX matching reference syntax.
 */

require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Customer/ProductController.php";

requireRole(["Customer"]);

$controller = new CustomerProductController();
$categoryFilter = ((int) ($_GET["category"] ?? 0) > 0 ? (int) ($_GET["category"] ?? 0) : 0);
$sizeFilter = (isset($_GET["size"]) && is_string($_GET["size"]) ? trim($_GET["size"]) : "");
$search = (isset($_GET["q"]) && is_string($_GET["q"]) ? trim($_GET["q"]) : "");

$data = $controller->listProducts($categoryFilter, $search, $sizeFilter);
$categories = $data["categories"];
$products = $data["products"];

$pageTitle = "Browse Products";
$extraCss = "../../assets/Customer/css/customer.css";
$extraJs = "../../assets/Customer/js/customer.js";
require_once __DIR__ . "/../Shared/Header.php";
?>
<div class="page-header">
    <h1>Our Clothing Collection</h1>
    <p>Search by product name or filter by category and size. Results update live with AJAX.</p>
</div>

<form class="filter-bar" method="get" action="">
    <input type="text" id="ajax-search-input" name="q" placeholder="Search clothing..." value="<?php echo htmlspecialchars((string) ($search), ENT_QUOTES, "UTF-8"); ?>">
    <select id="ajax-category-select" name="category">
        <option value="0">All Categories</option>
        <?php foreach ($categories as $cat) { ?>
            <option value="<?php echo (int) $cat["category_id"]; ?>" <?php if ($categoryFilter === (int) $cat["category_id"]) { echo "selected"; } ?>>
                <?php echo htmlspecialchars((string) ($cat["category_name"]), ENT_QUOTES, "UTF-8"); ?>
            </option>
        <?php } ?>
    </select>
    <select id="ajax-size-select" name="size">
        <option value="">All Sizes</option>
        <?php foreach (["S", "M", "L", "XL", "XXL", "XXXL", "Free Size"] as $sz) { ?>
            <option value="<?php echo htmlspecialchars((string) ($sz), ENT_QUOTES, "UTF-8"); ?>" <?php if ($sizeFilter === $sz) { echo "selected"; } ?>><?php echo htmlspecialchars((string) ($sz), ENT_QUOTES, "UTF-8"); ?></option>
        <?php } ?>
    </select>
    <button type="submit" class="btn btn-green">Search</button>
    <a class="btn btn-secondary" href="../../View/Customer/products.php">Reset</a>
</form>

<div id="product-grid"
     class="product-grid"
     aria-live="polite"
     data-ajax-url="../../Controller/Customer/ProductController.php"
     data-details-url="../../View/Customer/product_details.php">
    <?php if (empty($products)) { ?>
        <div class="empty-state">No products found matching your search.</div>
    <?php } else { ?>
        <?php foreach ($products as $p) { ?>
            <div class="product-card">
                <div>
                    <div class="product-image-box">
                        <?php if (!empty($p["image_url"])) { ?>
                            <img src="<?php echo htmlspecialchars((string) ((strpos($p["image_url"], "http") === 0 ? $p["image_url"] : "../../" . (substr($p["image_url"], 0, 1) === "/" ? substr($p["image_url"], 1) : $p["image_url"]))), ENT_QUOTES, "UTF-8"); ?>" alt="<?php echo htmlspecialchars((string) ($p["product_name"]), ENT_QUOTES, "UTF-8"); ?>">
                        <?php } else { ?>
                            No Image
                        <?php } ?>
                    </div>
                    <span class="tag-pink"><?php echo htmlspecialchars((string) ($p["category_name"]), ENT_QUOTES, "UTF-8"); ?></span>
                    <h3><?php echo htmlspecialchars((string) ($p["product_name"]), ENT_QUOTES, "UTF-8"); ?></h3>
                    <p class="text-muted"><?php echo htmlspecialchars((string) ($p["description"] ?? ""), ENT_QUOTES, "UTF-8"); ?></p>
                </div>
                <div>
                    <div class="product-price"><?php echo "Tk " . round((float) ($p["price"]), 2); ?></div>
                    <?php if (!empty($p["sizes_list"])) { ?>
                        <p class="text-muted">Sizes: <strong><?php echo htmlspecialchars((string) ($p["sizes_list"]), ENT_QUOTES, "UTF-8"); ?></strong></p>
                    <?php } ?>
                    <p>
                        <?php if ((int) $p["total_stock"] > 0) { ?>
                            <span class="badge badge-active">In Stock (<?php echo (int) $p["total_stock"]; ?>)</span>
                        <?php } else { ?>
                            <span class="badge badge-inactive">Out of Stock</span>
                        <?php } ?>
                    </p>
                    <a class="btn btn-green" href="../../View/Customer/product_details.php?id=<?php echo htmlspecialchars((string) ((int) $p["product_id"]), ENT_QUOTES, "UTF-8"); ?>">View Details</a>
                </div>
            </div>
        <?php } ?>
    <?php } ?>
</div>
<?php require_once __DIR__ . "/../Shared/Footer.php"; ?>

<?php
/**
 * File: View/Customer/home.php
 * Purpose: Customer dashboard and featured products matching reference syntax.
 */

require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Customer/CustomerHomeController.php";

requireRole(["Customer"]);

$controller = new CustomerHomeController();
$data = $controller->getHomeData(((int) ($_SESSION["user_id"] ?? 0)));
$stats = $data["stats"];
$categories = $data["categories"];
$featuredProducts = $data["featuredProducts"];

$pageTitle = "Customer Home";
$extraCss = "../../assets/Customer/css/customer.css";
require_once __DIR__ . "/../Shared/Header.php";
?>
<div class="page-header">
    <h1>Welcome, <?php echo htmlspecialchars((string) (($_SESSION["full_name"] ?? "")), ENT_QUOTES, "UTF-8"); ?>!</h1>
    <p>Browse our latest clothing collection, manage your cart, and track your orders.</p>
</div>

<div class="stats-grid">
    <div class="stat-card stat-pink">
        <div class="stat-label">Items in Cart</div>
        <div class="stat-value"><?php echo (int) $stats["cart_items"]; ?></div>
    </div>
    <div class="stat-card stat-green">
        <div class="stat-label">Total Orders</div>
        <div class="stat-value"><?php echo (int) $stats["total_orders"]; ?></div>
    </div>
    <div class="stat-card stat-warning">
        <div class="stat-label">Active / Ongoing Orders</div>
        <div class="stat-value"><?php echo (int) $stats["pending_orders"]; ?></div>
    </div>
    <div class="stat-card stat-green">
        <div class="stat-label">Delivered Orders</div>
        <div class="stat-value"><?php echo (int) $stats["delivered_orders"]; ?></div>
    </div>
</div>

<div class="card card-sage">
    <h2>Shop by Category</h2>
    <div class="quick-links">
        <a class="btn" href="../../View/Customer/products.php">All Products</a>
        <?php foreach ($categories as $cat) { ?>
            <a class="btn btn-green" href="../../View/Customer/products.php?category=<?php echo htmlspecialchars((string) ((int) $cat["category_id"]), ENT_QUOTES, "UTF-8"); ?>">
                <?php echo htmlspecialchars((string) ($cat["category_name"]), ENT_QUOTES, "UTF-8"); ?>
            </a>
        <?php } ?>
    </div>
</div>

<div class="card">
    <h2>Featured Products</h2>
    <?php if (empty($featuredProducts)) { ?>
        <div class="empty-state">No products are available yet. Please check back soon!</div>
    <?php } else { ?>
        <div class="product-grid">
            <?php foreach ($featuredProducts as $p) { ?>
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
        </div>
    <?php } ?>
</div>
<?php require_once __DIR__ . "/../Shared/Footer.php"; ?>

<?php
/**
 * File: View/Customer/product_details.php
 * Purpose: Product details and add-to-cart matching reference syntax.
 */

require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Customer/ProductController.php";

requireRole(["Customer"]);

$productId = ((int) ($_GET["id"] ?? 0) > 0 ? (int) ($_GET["id"] ?? 0) : 0);
$productController = new CustomerProductController();
$details = $productId > 0 ? $productController->getProductDetails($productId) : null;

$pageTitle = $details ? $details["product"]["product_name"] : "Product Not Found";
$extraCss = "../../assets/Customer/css/customer.css";
require_once __DIR__ . "/../Shared/Header.php";
?>
<?php if (!$details) { ?>
    <div class="card">
        <h1>Product Not Found</h1>
        <p>This product does not exist or is currently unavailable.</p>
        <a class="btn btn-green" href="../../View/Customer/products.php">Back to Products</a>
    </div>
<?php } else { ?>
    <?php
        $product = $details["product"];
        $variants = $details["variants"];
    ?>
    <p><a class="btn btn-secondary btn-small" href="../../View/Customer/products.php">&larr; Back to Products</a></p>

    <div class="card">
        <div class="details-layout">
            <div class="details-image">
                <?php if (!empty($product["image_url"])) { ?>
                    <img src="<?php echo htmlspecialchars((string) ((strpos($product["image_url"], "http") === 0 ? $product["image_url"] : "../../" . (substr($product["image_url"], 0, 1) === "/" ? substr($product["image_url"], 1) : $product["image_url"]))), ENT_QUOTES, "UTF-8"); ?>" alt="<?php echo htmlspecialchars((string) ($product["product_name"]), ENT_QUOTES, "UTF-8"); ?>">
                <?php } else { ?>
                    <span>No Image Available</span>
                <?php } ?>
            </div>

            <div class="details-info">
                <span class="tag-pink"><?php echo htmlspecialchars((string) ($product["category_name"]), ENT_QUOTES, "UTF-8"); ?></span>
                <h1><?php echo htmlspecialchars((string) ($product["product_name"]), ENT_QUOTES, "UTF-8"); ?></h1>
                <div class="product-price"><?php echo "Tk " . round((float) ($product["price"]), 2); ?></div>
                <p><?php echo htmlspecialchars((string) ($product["description"] ?? "No description provided."), ENT_QUOTES, "UTF-8"); ?></p>

                <?php
                    $hasStock = false;
                    foreach ($variants as $v) {
                        if ((int) $v["stock_quantity"] > 0) {
                            $hasStock = true;
                            break;
                        }
                    }
                ?>
                <?php if (empty($variants)) { ?>
                    <div class="alert alert-info">No sizes or colors are currently available for this product.</div>
                <?php } elseif (!$hasStock) { ?>
                    <div class="alert alert-info">All sizes and colors for this product are currently out of stock.</div>
                    <button type="button" class="btn btn-secondary" disabled>Out of Stock</button>
                <?php } else { ?>
                    <form method="post" action="../../Controller/Customer/cartAction.php">
                        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?php echo (int) $product["product_id"]; ?>">

                        <div class="form-group">
                            <label for="variant_id">Select Size &amp; Color</label>
                            <select name="variant_id" id="variant_id" required>
                                <?php foreach ($variants as $v) { ?>
                                    <option value="<?php echo (int) $v["variant_id"]; ?>" <?php if ((int) $v["stock_quantity"] === 0) { echo "disabled"; } ?>>
                                        <?php echo htmlspecialchars((string) ($v["size"] . " - " . $v["color"] . " (" . (int) $v["stock_quantity"] . " in stock)"), ENT_QUOTES, "UTF-8"); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="quantity">Quantity</label>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" max="50" required>
                        </div>

                        <button type="submit" class="btn">Add to Cart</button>
                    </form>
                <?php } ?>
            </div>
        </div>
    </div>
<?php } ?>
<?php require_once __DIR__ . "/../Shared/Footer.php"; ?>

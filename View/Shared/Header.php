<?php
/**
 * File: View/Shared/Header.php
 * Purpose: Simple shared HTML header using plain relative paths (no url() helper).
 */

require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Shared/functions.php";

$base = $base ?? "../../";
$pageTitle = $pageTitle ?? "Clothing Brand Management System";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars((string) ($pageTitle), ENT_QUOTES, "UTF-8"); ?></title>
    <link rel="icon" type="image/png" href="<?php echo $base; ?>assets/common/images/logo/favicon.png">
    <link rel="shortcut icon" type="image/png" href="<?php echo $base; ?>assets/common/images/logo/favicon.png">
    <link rel="stylesheet" href="<?php echo $base; ?>assets/common/css/common.css">
    <?php if (isset($extraCss) && $extraCss !== "") { ?>
        <link rel="stylesheet" href="<?php echo $extraCss; ?>">
    <?php } ?>
    <script src="<?php echo $base; ?>assets/common/js/common.js" defer></script>
    <?php if (isset($extraJs) && $extraJs !== "") { ?>
        <script src="<?php echo $extraJs; ?>" defer></script>
    <?php } ?>
</head>
<body>
    <?php require_once __DIR__ . "/Navbar.php"; ?>

    <main class="main-content">
        <?php require_once __DIR__ . "/Messages.php"; ?>

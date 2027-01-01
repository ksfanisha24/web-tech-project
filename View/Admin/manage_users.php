<?php
/**
 * File: View/Admin/manage_users.php
 * Purpose: Admin user management page matching reference syntax.
 */

require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Admin/UserController.php";

requireRole(["Admin"]);

$controller = new UserController();
$currentAdminId = (int) ($_SESSION["user_id"] ?? 0);

$roleFilter = (isset($_GET["role"]) && is_string($_GET["role"]) ? trim($_GET["role"]) : "");
$search = (isset($_GET["q"]) && is_string($_GET["q"]) ? trim($_GET["q"]) : "");
$editId = ((int) ($_GET["edit"] ?? 0) > 0 ? (int) ($_GET["edit"] ?? 0) : 0);
$editUser = $editId > 0 ? $controller->getUser($editId) : null;
$users = $controller->index($roleFilter, $search);

$pageTitle = "Manage Users";
$extraCss = "../../assets/Admin/css/admin.css";
$extraJs = "../../assets/Admin/js/admin.js";
require_once __DIR__ . "/../Shared/Header.php";
?>
<div class="page-header">
    <h1>Manage Users</h1>
    <p>Create new user accounts, edit roles or statuses, approve pending registrations, or remove users.</p>
</div>

<div class="card">
    <h2><?php echo $editUser ? "Edit User #" . (int) $editUser["user_id"] : "Add New User Account"; ?></h2>
    <div id="js-form-error" class="js-error"></div>

    <form method="post" action="../../Controller/Admin/userAction.php" onsubmit="return validateUserForm(this);" novalidate>
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="user_id" value="<?php echo $editUser ? (int) $editUser["user_id"] : 0; ?>">

        <div class="form-row">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" value="<?php echo htmlspecialchars((string) ($editUser["full_name"] ?? ""), ENT_QUOTES, "UTF-8"); ?>" maxlength="100" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars((string) ($editUser["email"] ?? ""), ENT_QUOTES, "UTF-8"); ?>" maxlength="150" required>
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars((string) ($editUser["phone"] ?? ""), ENT_QUOTES, "UTF-8"); ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Role</label>
                <select name="role">
                    <?php foreach (["Customer", "Manager", "Staff", "Admin"] as $r) { ?>
                        <option value="<?php echo htmlspecialchars((string) ($r), ENT_QUOTES, "UTF-8"); ?>" <?php if (($editUser["role"] ?? "Customer") === $r) { echo "selected"; } ?>>
                            <?php echo htmlspecialchars((string) ($r), ENT_QUOTES, "UTF-8"); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group">
                <label>Account Status</label>
                <select name="account_status">
                    <?php foreach (["Active", "Pending", "Inactive"] as $s) { ?>
                        <option value="<?php echo htmlspecialchars((string) ($s), ENT_QUOTES, "UTF-8"); ?>" <?php if (($editUser["account_status"] ?? "Active") === $s) { echo "selected"; } ?>>
                            <?php echo htmlspecialchars((string) ($s), ENT_QUOTES, "UTF-8"); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <?php if (!$editUser) { ?>
                <div class="form-group">
                    <label>Password (min 8 chars + 1 number)</label>
                    <input type="password" name="password" maxlength="72" required>
                </div>
            <?php } ?>
        </div>

        <div class="form-group">
            <label>Address</label>
            <textarea name="address"><?php echo htmlspecialchars((string) ($editUser["address"] ?? ""), ENT_QUOTES, "UTF-8"); ?></textarea>
        </div>

        <button type="submit" class="btn btn-green"><?php echo $editUser ? "Update User" : "Create User"; ?></button>
        <?php if ($editUser) { ?>
            <a class="btn btn-secondary" href="../../View/Admin/manage_users.php">Cancel Edit</a>
        <?php } ?>
    </form>
</div>

<div class="card">
    <h2>Registered Users</h2>
    <form class="filter-bar" method="get" action="">
        <input type="text" name="q" placeholder="Search by name or email" value="<?php echo htmlspecialchars((string) ($search), ENT_QUOTES, "UTF-8"); ?>">
        <select name="role">
            <option value="">All Roles</option>
            <?php foreach (["Admin", "Manager", "Staff", "Customer"] as $r) { ?>
                <option value="<?php echo htmlspecialchars((string) ($r), ENT_QUOTES, "UTF-8"); ?>" <?php if ($roleFilter === $r) { echo "selected"; } ?>><?php echo htmlspecialchars((string) ($r), ENT_QUOTES, "UTF-8"); ?></option>
            <?php } ?>
        </select>
        <button type="submit" class="btn btn-green">Filter</button>
        <a class="btn btn-secondary" href="../../View/Admin/manage_users.php">Reset</a>
    </form>

    <?php if (empty($users)) { ?>
        <div class="empty-state">No users found.</div>
    <?php } else { ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user) { ?>
                        <tr class="<?php echo $user["account_status"] === "Pending" ? "pending-highlight" : ""; ?>">
                            <td><?php echo (int) $user["user_id"]; ?></td>
                            <td><?php echo htmlspecialchars((string) ($user["full_name"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo htmlspecialchars((string) ($user["email"]), ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo htmlspecialchars((string) ($user["phone"] ?? "-"), ENT_QUOTES, "UTF-8"); ?></td>
                            <td><span class="tag-pink"><?php echo htmlspecialchars((string) ($user["role"]), ENT_QUOTES, "UTF-8"); ?></span></td>
                            <td><span class="badge <?php echo htmlspecialchars((string) ((in_array($user["account_status"], ["Active","Delivered","Paid"], true) ? "badge-active" : (in_array($user["account_status"], ["Inactive","Cancelled","Failed","Refunded"], true) ? "badge-inactive" : "badge-warning"))), ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars((string) ($user["account_status"]), ENT_QUOTES, "UTF-8"); ?></span></td>
                            <td>
                                <a class="btn btn-edit btn-small" href="../../View/Admin/manage_users.php?edit=<?php echo htmlspecialchars((string) ((int) $user["user_id"]), ENT_QUOTES, "UTF-8"); ?>">Edit</a>
                                <?php if ($user["account_status"] !== "Active") { ?>
                                    <form class="inline-form" method="post" action="../../Controller/Admin/userAction.php">
                                        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="user_id" value="<?php echo (int) $user["user_id"]; ?>">
                                        <input type="hidden" name="account_status" value="Active">
                                        <button type="submit" class="btn btn-green btn-small">Activate</button>
                                    </form>
                                <?php } ?>
                                <?php if ((int) $user["user_id"] !== $currentAdminId) { ?>
                                    <form class="inline-form" method="post" action="../../Controller/Admin/userAction.php" onsubmit="return confirm('Delete or deactivate this user account?');">
                                        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="user_id" value="<?php echo (int) $user["user_id"]; ?>">
                                        <button type="submit" class="btn btn-danger btn-small">Delete</button>
                                    </form>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</div>
<?php require_once __DIR__ . "/../Shared/Footer.php"; ?>

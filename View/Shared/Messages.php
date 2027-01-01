<?php
$flashMessages = $_SESSION["flash_messages"] ?? [];
unset($_SESSION["flash_messages"]);
if (!empty($flashMessages)) { ?>
    <div class="flash-messages">
        <?php foreach ($flashMessages as $flash) { ?>
            <div class="alert alert-<?php echo htmlspecialchars((string) ($flash["type"]), ENT_QUOTES, "UTF-8"); ?>" title="Click to close">
                <?php echo htmlspecialchars((string) ($flash["message"]), ENT_QUOTES, "UTF-8"); ?>
            </div>
        <?php } ?>
    </div>
<?php } ?>

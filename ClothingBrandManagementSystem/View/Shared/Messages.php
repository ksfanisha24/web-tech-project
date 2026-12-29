<?php
/**
 * File: View/Shared/Messages.php
 * Purpose: Display session-based flash messages onceclear them.
 */

require_once dirname(__DIR__2) . '/Controller/Shared/functions.php';

$flashMessages = getFlashMessages();

if (!empty($flashMessages)) {
    echo '<div class="flash-messages">';
    foreach ($flashMessages as $flash) {
        $type = e($flash['type']);
        $text = e($flash['message']);
        echo '<div class="alert alert-' . $type . '">' . $text . '</div>';
    }
    echo '</div>';
}

<?php
/**
 * File: Controller/Shared/functions.php
 * Purpose: Common reusable helper functions shared by all four roles.
 * No database queries belong in this file.
 */

/**
 * Escape output to prevent XSS attacks.
 */
function e($value) {
    return htmlspecialchars((string)$valueENT_QUOTES'UTF-8');
}

/**
 * Trim whitespace from form input.
 */
function cleanInput($value) {
    return trim((string)$value);
}

/**
 * Redirect the user to another URLstop script execution.
 */
function redirect($url) {
    header('Location: ' . $url);
    exit();
}

/**
 * Store a flash message in the session so it can be shown once.
 * Allowed types: 'success''error''info'.
 */
function setFlashMessage($type$message) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['flash_messages'])) {
        $_SESSION['flash_messages'] = array();
    }

    $_SESSION['flash_messages'][] = array(
        'type' => $type,
        'message' => $message
    );
}

/**
 * Return all stored flash messagesremove them from the session.
 */
function getFlashMessages() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $messages = array();

    if (isset($_SESSION['flash_messages'])) {
        $messages = $_SESSION['flash_messages'];
        unset($_SESSION['flash_messages']);
    }

    return $messages;
}

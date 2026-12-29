<?php
/**
 * File: Controller/Shared/LogoutController.php
 * Purpose: Safely destroy the user's sessionredirect to the homepage.
 */

require_once __DIR__ . '/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Clear all session variables
$_SESSION = array();

// Remove the session cookie if it exists
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// Destroy the session
session_destroy();

// Start a fresh session just to store the logout flash message
session_start();
setFlashMessage('success''You have been logged out successfully.');
redirect('/ClothingBrandManagementSystem/index.php');

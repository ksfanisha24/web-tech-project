<?php
/**
 * File: Controller/Shared/AuthController.php
 * Purpose: Shared session managementauthenticationand role authorization.
 *
 * Uses the actual database column names from `users`:
 * - user_id
 * - full_name
 * - role ('Admin''Manager''Staff''Customer')
 */

require_once __DIR__ . '/functions.php';

// Start the session if it has not been started yet
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 15-minute idle session timeout (15 * 60 = 900 seconds)
$idleTimeoutSeconds = 900;

if (isset($_SESSION['last_activity'])) {
    $elapsedTime = time() - $_SESSION['last_activity'];

    if ($elapsedTime > $idleTimeoutSeconds) {
        // Clear session data on timeout
        session_unset();
        session_destroy();
        session_start();
        setFlashMessage('info''Your session expired due to inactivity. Please log in again.');
        redirect('/ClothingBrandManagementSystem/index.php');
    }
}

// Update last activity timestamp
$_SESSION['last_activity'] = time();

/**
 * Return the default dashboard/home URL for a given role.
 */
function getRoleHomeUrl($role) {
    switch ($role) {
        case 'Admin':
            return '/ClothingBrandManagementSystem/View/Admin/dashboard.php';
        case 'Manager':
            return '/ClothingBrandManagementSystem/View/Manager/dashboard.php';
        case 'Staff':
            return '/ClothingBrandManagementSystem/View/Staff/dashboard.php';
        case 'Customer':
        default:
            return '/ClothingBrandManagementSystem/View/Customer/home.php';
    }
}

/**
 * Handle login form submission using UserModelpassword_verify().
 * Returns an error message string on failureor redirects on success.
 */
function handleLogin($email$password) {
    require_once dirname(__DIR__2) . '/Model/UserModel.php';

    $email = cleanInput($email);

    if (empty($email) || empty($password)) {
        return 'Please enter both emailpassword.';
    }

    $userModel = new UserModel();
    $user = $userModel->getUserByEmail($email);

    if (!$user || !password_verify($password$user['password'])) {
        return 'Invalid email or password.';
    }

    if ($user['account_status'] !== 'Active') {
        return 'Your account is not active. Please contact the administrator.';
    }

    loginUser($user);
    setFlashMessage('success''Welcome back' . $user['full_name'] . '!');
    redirect(getRoleHomeUrl($user['role']));
}

/**
 * Handle registration form submission using UserModelpassword_hash().
 * Returns an error message string on failureor redirects on success.
 */
function handleRegister($fullName$email$phone$password$confirmPassword$role = 'Customer'$address = null) {
    require_once dirname(__DIR__2) . '/Model/UserModel.php';

    $fullName = cleanInput($fullName);
    $email = cleanInput($email);
    $phone = cleanInput($phone);
    $address = $address !== null ? cleanInput($address) : null;

    $allowedRoles = array('Admin''Manager''Staff''Customer');
    if (!in_array($role$allowedRoles)) {
        $role = 'Customer';
    }

    if (empty($fullName) || empty($email) || empty($password)) {
        return 'Full nameemailand password are required.';
    }

    if (!filter_var($emailFILTER_VALIDATE_EMAIL)) {
        return 'Please enter a valid email address.';
    }

    if ($password !== $confirmPassword) {
        return 'Passwords do not match.';
    }

    $userModel = new UserModel();
    $existingUser = $userModel->getUserByEmail($email);

    if ($existingUser) {
        return 'An account with this email already exists.';
    }

    $hashedPassword = password_hash($passwordPASSWORD_DEFAULT);
    $newUserId = $userModel->createUser($fullName$email$phone$hashedPassword$role$address);

    if (!$newUserId) {
        return 'Registration failed. Please try again.';
    }

    setFlashMessage('success''Registration successful! Please log in.');
    redirect('/ClothingBrandManagementSystem/View/' . $role . '/login.php');
}

/**
 * Log a user instore their basic info in session variables.
 * Uses session_regenerate_id(true) to prevent session fixation.
 */
function loginUser($user) {
    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['last_activity'] = time();
}

/**
 * Check whether a user is currently logged in.
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Return the logged-in user's roleor null if not logged in.
 */
function getCurrentUserRole() {
    if (isset($_SESSION['role'])) {
        return $_SESSION['role'];
    }
    return null;
}

/**
 * Return the logged-in user's full nameor null if not logged in.
 */
function getCurrentUserName() {
    if (isset($_SESSION['full_name'])) {
        return $_SESSION['full_name'];
    }
    return null;
}

/**
 * Authentication check: redirect unauthenticated users to a login page.
 */
function requireLogin($loginUrl = '/ClothingBrandManagementSystem/View/Customer/login.php') {
    if (!isLoggedIn()) {
        setFlashMessage('error''Please log in to access this page.');
        redirect($loginUrl);
    }
}

/**
 * Authorization check: ensure the logged-in user has one of the allowed roles.
 * Returns HTTP 403 if the user does not have permission.
 *
 * Example: requireRole(array('Admin'));
 * Example: requireRole(array('Admin''Manager'));
 */
function requireRole($allowedRoles) {
    // First make sure the user is logged in
    requireLogin();

    $currentRole = getCurrentUserRole();
    $isAllowed = false;

    foreach ($allowedRoles as $role) {
        if (strtolower($currentRole) === strtolower($role)) {
            $isAllowed = true;
            break;
        }
    }

    if (!$isAllowed) {
        http_response_code(403);
        echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>403 Forbidden</title></head><body>';
        echo '<h1>403 Forbidden</h1>';
        echo '<p>You do not have permission to access this page.</p>';
        echo '</body></html>';
        exit();
    }
}

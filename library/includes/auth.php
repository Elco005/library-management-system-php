<?php
if (!defined('APP_STARTED')) {
    die('Direct access not allowed');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Require login
 */
function requireLogin()
{
    if (!isLoggedIn()) {
        $_SESSION['error'] = LOGIN_REQUIRED;
        redirect('login.php');
    }
}

/**
 * Login user
 */
function loginUser($username, $role = ROLE_MEMBER)
{
    $_SESSION['user'] = $username;
    $_SESSION['role'] = $role;
}

/**
 * Logout user
 */
function logoutUser()
{
    session_unset();
    session_destroy();
}

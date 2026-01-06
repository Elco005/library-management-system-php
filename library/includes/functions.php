<?php
if (!defined('APP_STARTED')) {
    die('Direct access not allowed');
}

/**
 * Escape output safely
 */
function e($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect helper
 */
function redirect($url)
{
    header("Location: $url");
    exit();
}

/**
 * Check if user is logged in
 */
function isLoggedIn()
{
    return isset($_SESSION['user']);
}

/**
 * Flash message helper
 */
function flash($name, $message = '')
{
    if ($message !== '') {
        $_SESSION[$name] = $message;
    } elseif (isset($_SESSION[$name])) {
        echo '<div class="success">' . e($_SESSION[$name]) . '</div>';
        unset($_SESSION[$name]);
    }
}

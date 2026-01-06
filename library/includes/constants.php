<?php
// Prevent direct access
if (!defined('APP_STARTED')) {
    die('Direct access not allowed');
}

/*
|--------------------------------------------------------------------------
| User Roles
|--------------------------------------------------------------------------
*/
define('ROLE_ADMIN', 'admin');
define('ROLE_LIBRARIAN', 'librarian');
define('ROLE_MEMBER', 'member');

/*
|--------------------------------------------------------------------------
| System Messages
|--------------------------------------------------------------------------
*/
define('LOGIN_REQUIRED', 'Please login to continue.');
define('ACCESS_DENIED', 'You do not have permission to access this page.');

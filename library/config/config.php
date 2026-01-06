<?php
// Prevent direct access
if (!defined('APP_STARTED')) {
    define('APP_STARTED', true);
}

/*
|--------------------------------------------------------------------------
| Application Configuration
|--------------------------------------------------------------------------
*/

define('APP_NAME', 'Library Management System');
define('APP_URL', 'http://localhost/library-ms');

/*
|--------------------------------------------------------------------------
| Session Configuration
|--------------------------------------------------------------------------
*/

define('SESSION_NAME', 'library_session');
session_name(SESSION_NAME);

/*
|--------------------------------------------------------------------------
| Error Reporting (Turn OFF in production)
|--------------------------------------------------------------------------
*/

error_reporting(E_ALL);
ini_set('display_errors', 1);

/*
|--------------------------------------------------------------------------
| Default Timezone
|--------------------------------------------------------------------------
*/

date_default_timezone_set('Africa/Nairobi'); // Change if needed

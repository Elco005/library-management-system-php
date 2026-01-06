<?php
define('APP_STARTED', true);
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/constants.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireLogin();
if ($_SESSION['role'] !== ROLE_ADMIN) die(ACCESS_DENIED);

include '../includes/header.php';
?>

<div class="container">
    <h2>⚙ System Settings</h2>

    <table class="admin-table">
        <tr><th>Setting</th><th>Value</th></tr>
        <tr><td>App Name</td><td><?= APP_NAME ?></td></tr>
        <tr><td>Timezone</td><td><?= date_default_timezone_get() ?></td></tr>
    </table>
</div>

<?php include '../includes/footer.php'; ?>

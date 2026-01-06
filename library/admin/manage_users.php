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
    <h2>👥 Manage Users</h2>

    <table class="admin-table">
        <tr>
            <th>Username</th>
            <th>Role</th>
            <th>Status</th>
        </tr>
        <tr>
            <td>admin</td>
            <td><span class="badge">Admin</span></td>
            <td>Active</td>
        </tr>
        <tr>
            <td>john_doe</td>
            <td><span class="badge">Member</span></td>
            <td>Active</td>
        </tr>
    </table>
</div>

<?php include '../includes/footer.php'; ?>

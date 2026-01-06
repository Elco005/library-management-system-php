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
    <h2>🗂 Book Categories</h2>

    <form class="admin-form">
        <input type="text" placeholder="New Category">
        <button>Add</button>
    </form>

    <table class="admin-table">
        <tr><th>Category</th></tr>
        <tr><td>Technology</td></tr>
        <tr><td>Science</td></tr>
        <tr><td>Literature</td></tr>
    </table>
</div>

<?php include '../includes/footer.php'; ?>

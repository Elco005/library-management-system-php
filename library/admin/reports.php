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
    <h2>📊 Reports</h2>

    <div class="admin-grid">
        <div class="admin-card">
            <h3>📚 Total Books</h3>
            <p>120</p>
        </div>
        <div class="admin-card">
            <h3>📖 Issued</h3>
            <p>45</p>
        </div>
        <div class="admin-card">
            <h3>👤 Users</h3>
            <p>60</p>
        </div>
        <div class="admin-card">
            <h3>⏰ Overdue</h3>
            <p>5</p>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

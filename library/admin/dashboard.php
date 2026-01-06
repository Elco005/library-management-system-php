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
    <h2>👑 Admin Dashboard</h2>

    <div class="admin-grid">
        <div class="admin-card">
            <h3>👥 Users</h3>
            <p>Manage system users</p>
            <a href="manage_users.php">Open</a>
        </div>

        <div class="admin-card">
            <h3>📚 Books</h3>
            <p>Library book inventory</p>
            <a href="manage_books.php">Open</a>
        </div>

        <div class="admin-card">
            <h3>🗂 Categories</h3>
            <p>Book classifications</p>
            <a href="categories.php">Open</a>
        </div>

        <div class="admin-card">
            <h3>📊 Reports</h3>
            <p>Statistics & insights</p>
            <a href="reports.php">Open</a>
        </div>

        <div class="admin-card">
            <h3>⚙ Settings</h3>
            <p>System configuration</p>
            <a href="settings.php">Open</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

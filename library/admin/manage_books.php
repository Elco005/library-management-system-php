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
    <h2>📚 Manage Books</h2>

    <form class="admin-form">
        <input type="text" placeholder="Book Title">
        <input type="text" placeholder="Author">
        <button>Add Book</button>
    </form>

    <table class="admin-table">
        <tr>
            <th>Title</th>
            <th>Author</th>
            <th>Status</th>
        </tr>
        <tr>
            <td>Clean Code</td>
            <td>Robert C. Martin</td>
            <td>Available</td>
        </tr>
    </table>
</div>

<?php include '../includes/footer.php'; ?>

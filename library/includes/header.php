<?php
if (!defined('APP_STARTED')) {
    die('Direct access not allowed');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/admin.css">
</head>
<body>

<header class="container">
    <h1>📚 <?= APP_NAME ?></h1>

    <nav class="nav">
        <a href="index.php">Home</a>

        <?php if (isLoggedIn()): ?>
            <span>Hello, <?= e($_SESSION['user']) ?></span>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>

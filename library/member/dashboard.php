<?php include '../includes/header.php'; ?>

<div class="container">
    <h2>👤 Member Dashboard</h2>

    <div class="member-grid">
        <div class="member-card">
            <h3>🔍 Search Books</h3>
            <p>Find and reserve books</p>
            <a href="search_books.php">Explore</a>
        </div>

        <div class="member-card">
            <h3>📚 My Books</h3>
            <p>View borrowed books</p>
            <a href="my_books.php">View</a>
        </div>

        <div class="member-card">
            <h3>📌 Reservations</h3>
            <p>Check reservations</p>
            <a href="reservations.php">Open</a>
        </div>

        <div class="member-card">
            <h3>💰 Fines</h3>
            <p>Outstanding payments</p>
            <a href="fines.php">Check</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>


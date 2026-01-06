<?php include '../includes/header.php'; ?>

<div class="container">
    <h2>🔍 Search Books</h2>

    <form class="member-form">
        <input type="text" placeholder="Search by title or author">
        <select>
            <option>All Categories</option>
            <option>Technology</option>
            <option>Science</option>
        </select>
        <button>Search</button>
    </form>

    <table class="member-table">
        <tr>
            <th>Title</th>
            <th>Author</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <tr>
            <td>Clean Code</td>
            <td>Robert C. Martin</td>
            <td><span class="badge badge-success">Available</span></td>
            <td><button class="badge badge-warning">Reserve</button></td>
        </tr>
    </table>
</div>

<?php include '../includes/footer.php'; ?>


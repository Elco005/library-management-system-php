<?php
session_start();
require_once "../config/database.php"; // Your DB connection file
require_once "../includes/auth.php";   // Ensure only admin can access

// Only allow admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$msg = "";

if (isset($_POST['add_book'])) {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $category = trim($_POST['category']);
    $year = trim($_POST['year']);

    // Handle cover upload
    $coverName = "default.jpg"; // Default cover

    if (!empty($_FILES['cover']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $msg = "Only JPG, PNG, or WEBP images allowed!";
        } else {
            $coverName = time() . "_" . basename($_FILES['cover']['name']);
            $target = "../uploads/book_covers/" . $coverName;

            if (!move_uploaded_file($_FILES['cover']['tmp_name'], $target)) {
                $msg = "Failed to upload image!";
                $coverName = "default.jpg";
            }
        }
    }

    // Insert into database
    if (empty($msg)) {
        $stmt = $conn->prepare("INSERT INTO books (title, author, category, year, cover) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $title, $author, $category, $year, $coverName);

        if ($stmt->execute()) {
            $msg = "Book added successfully!";
        } else {
            $msg = "Database error: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Book | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #0f172a;
            color: #fff;
            padding: 30px;
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
        }
        form {
            max-width: 600px;
            margin: auto;
            background: rgba(255,255,255,0.1);
            padding: 30px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
        }
        input, select {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 8px;
            border: none;
        }
        button {
            padding: 14px 30px;
            border-radius: 30px;
            border: none;
            background: #00e5ff;
            color: #000;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #00bcd4;
            transform: translateY(-3px);
        }
        .message {
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h1>➕ Add New Book</h1>

<?php if ($msg): ?>
    <div class="message"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Book Title" required>
    <input type="text" name="author" placeholder="Author" required>
    <input type="text" name="category" placeholder="Category" required>
    <input type="number" name="year" placeholder="Year of Publication" min="1000" max="<?= date("Y") ?>" required>
    <input type="file" name="cover" accept="image/*">
    <button type="submit" name="add_book">Add Book</button>
</form>

</body>
</html>

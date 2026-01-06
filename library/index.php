<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Library Management System</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        /* RESET */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: #ffffff;
        }

        /* HERO SECTION */
        .hero {
            height: 100vh;
            background: url("assets/images/library.png") no-repeat center center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            text-align: center;
        }

        .overlay {
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.65);
        }

        .hero-content {
            position: relative;
            max-width: 700px;
            padding: 20px;
            animation: fadeIn 1.2s ease;
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 1.1rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        /* BUTTONS */
        .buttons a {
            margin: 10px;
        }

        .btn {
            padding: 14px 32px;
            border-radius: 30px;
            background: #00e5ff;
            color: #000;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
            display: inline-block;
        }

        .btn:hover {
            background: #00bcd4;
            transform: translateY(-4px);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #00e5ff;
            color: #00e5ff;
        }

        .btn-outline:hover {
            background: #00e5ff;
            color: #000;
        }

        /* FEATURES */
        .features {
            background: #0f172a;
            padding: 80px 20px;
            text-align: center;
        }

        .features h2 {
            font-size: 2.1rem;
            margin-bottom: 50px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 1100px;
            margin: auto;
        }

        .card {
            background: rgba(255,255,255,0.12);
            padding: 30px;
            border-radius: 18px;
            backdrop-filter: blur(10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.45);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-10px);
        }

        .card h3 {
            margin-bottom: 10px;
        }

        /* FOOTER */
        footer {
            background: #020617;
            padding: 15px;
            text-align: center;
            font-size: 0.9rem;
        }

        /* ANIMATION */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.3rem;
            }

            .hero p {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>

<!-- HERO -->
<section class="hero">
    <div class="overlay"></div>

    <div class="hero-content">
        <h1>📚 Library Management System</h1>
        <p>
            Smart. Simple. Organized.<br>
            Manage books, borrowing, and returns with ease.
        </p>

        <div class="buttons">
            <a href="login.php" class="btn">Login</a>
            <a href="register.php" class="btn btn-outline">Register</a>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section class="features">
    <h2>📖 Why Choose Our Library?</h2>

    <div class="feature-grid">
        <div class="card">
            <h3>📚 Smart Book Search</h3>
            <p>Quickly find books by title, author, or category.</p>
        </div>

        <div class="card">
            <h3>🔄 Easy Borrow & Return</h3>
            <p>Seamless borrowing, renewal, and return process.</p>
        </div>

        <div class="card">
            <h3>💳 Fine Management</h3>
            <p>View and manage fines transparently and easily.</p>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    © 2026 Library Management System | All Rights Reserved
</footer>

</body>
</html>


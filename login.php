<?php
// Start the session
session_start();

// Include the database connection
require 'db.php';

// Handle login form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username']; // Changed to username
    $password = $_POST['password'];

    // Prepare and execute the query
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username"); // Updated to use username
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if user exists and password is correct
    if ($user && password_verify($password, $user['password'])) {
        // Set session variables
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username']; // Store username
        header("Location: dashboard.php"); // Redirect to dashboard
        exit;
    } else {
        $login_error = "Invalid username or password."; // Error message
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="images/fav.jpg" type="image/x-icon">
    <link rel="stylesheet" href="styles.css">
    <title>Login - Beauty Parlor</title>
    <style>
        /* Basic Reset */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            color: #333;
            overflow: hidden; /* Prevents scrollbars from appearing */
        }

        header {
            background-color: #ff6f61;
            color: white;
            padding: 15px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .logo {
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
            font-size: 2.10em;
            font-weight: bold;
        }

        nav ul {
            list-style: none;
            padding: 0;
        }

        nav ul li {
            display: inline;
            margin: 0 15px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s;
        }

        nav ul li a:hover {
            color: #ffd700; /* Golden color on hover */
        }

        .hero {
            background-image: url('https://naomisheadmasters.com/wp-content/uploads/2023/12/1679020438_en-idei-club-p-luxury-hair-salon-intere-instagram-11.jpg');
            background-size: cover; 
            height: 580px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
            position: relative;
            background-position: center; 
        }

        .hero:after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5); 
        }

        .login-container {
            background: linear-gradient(to bottom right, rgba(255, 255, 255, 0.9), rgba(255, 220, 220, 0.8));
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 400px;
            position: absolute;
            top: 250px; 
            left: 50%; 
            transform: translateX(-50%); 
            z-index: 1; 
        }
        
        h2 {
            color: #ff6f61;
            margin-bottom: 20px;
            text-align: center;
        }
        
        input[type="text"], input[type="password"] { 
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #e0e0e0;
            border-radius: 5px;
            font-size: 1em;
        }

        .login-button {
            background-color: #ff6f61;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
            width: 100%;
        }

        .login-button:hover {
            background-color: #ffd700;
        }

        .signup-link {
            margin-top: 20px;
            display: block;
            text-decoration: none;
            color: #ff6f61;
            text-align: center;
        }

        .signup-link:hover {
            text-decoration: underline;
        }

        footer {
            background-color: #ff6f61;
            color: white;
            padding: 10px;
            text-align: center;
        }

        .social-media a {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
        }

        .social-media a:hover {
            color: #ffd700; /* Golden color on hover */
        }
    </style>
</head>
<body>
   
    <header>
        <div class="logo">Beauty Parlor</div>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="booking.php">Book Appointment</a></li>
                <li><a href="#footer">About Us</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="signup.php">Signup</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <h1>Your Beauty, Our Passion</h1>
        <p>Welcome back! Please log in to continue.</p>
    </section>

    <div class="login-container">
        <h2>Login</h2>
        <?php if (isset($login_error)): ?>
            <p style="color: red; text-align: center;"><?= htmlspecialchars($login_error) ?></p>
        <?php endif; ?>
        <form action="" method="POST">
            <input type="text" name="username" placeholder="Username" required> <!-- Changed to username -->
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="login-button">Login</button>
        </form>
        <a href="signup.php" class="signup-link">Don't have an account? Sign Up</a>
    </div>

    <footer id="footer">
        <div class="social-media">
            <a href="#">Instagram</a>
            <a href="#">Facebook</a>
            <a href="#">Twitter</a>
        </div>
        <div class="contact-info">
            <p>Contact us: info@beautyparlor.com</p>
            <p>Phone: (123) 456-7890</p>
        </div>
    </footer>
</body>
</html>

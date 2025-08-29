<?php
session_start(); // Start the session
require 'db.php'; // Include the database connection

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars(trim($_POST['name'])); // Use username
    $email = htmlspecialchars(trim($_POST['email']));
    $password = trim($_POST['password']);

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Prepare the SQL statement
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)"); // Use username
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $hashedPassword);

    // Execute the statement and check for errors
    if ($stmt->execute()) {
        $_SESSION['user_id'] = $pdo->lastInsertId(); // Store user ID in session
        $_SESSION['user_name'] = $username; // Store username in session
        $_SESSION['success_message'] = "Account created successfully! You can now log in."; // Success message
        header("Location: login.php"); // Redirect to login page
        exit(); // Ensure no further code is executed
    } else {
        $error = "Error creating account. Please try again.";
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
    <title>Signup - Beauty Parlor</title>
    <style>
        /* Basic Reset */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: #F8F8F8; /* Light Gray */
            color: #2F4F4F; /* Dark Slate Gray */
            overflow: hidden; /* Prevents scrollbars from appearing */
        }

        header {
            background-color: #FF6F61; /* Soft Coral */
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
            color: #FFDAB9; /* Light Peach */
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

        .signup-container {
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
            color: #C2185B;
            margin-bottom: 20px;
        }

        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #e0e0e0;
            border-radius: 5px;
            font-size: 1em;
        }

        .signup-button {
            background-color: #FF6F61;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }

        .signup-button:hover {
            background-color: #FFDAB9;
        }

        .login-link {
            margin-top: 20px;
            display: block;
            text-decoration: none;
            color: #C2185B;
        }

        .login-link:hover {
            text-decoration: underline;
        }

        footer {
            background-color: #FF6F61;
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
            color: #FFDAB9;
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
                <li><a href="login.php">Login</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <h1>Your Beauty, Our Passion</h1>
        <p>Join us today! Please sign up to get started.</p>
    </section>

    <div class="signup-container">
        <h2>Sign Up</h2>
        
        <form action="" method="POST">
            <input type="text" name="name" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="signup-button">Sign Up</button>
        </form>
        <a href="login.php" class="login-link">Already have an account? Login</a>
        
        <?php 
        // Display success message
        if (isset($_SESSION['success_message'])) {
            echo "<p style='color:green;'>".$_SESSION['success_message']."</p>";
            unset($_SESSION['success_message']); // Clear the message after displaying it
        }
        // Display error message
        if (isset($error)) { 
            echo "<p style='color:red;'>$error</p>"; 
        } 
        ?>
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

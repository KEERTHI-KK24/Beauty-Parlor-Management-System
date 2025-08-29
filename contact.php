<?php
session_start(); // Start the session

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to the login page if not logged in
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capture and sanitize form data
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Example email sending code (ensure your server is configured for this):
    $to = 'keerthiashokan2004@gmail.com';
    $subject = 'Contact Form Submission from ' . $name;
    $body = "Name: $name\nEmail: $email\nMessage: $message";
    $headers = "From: no-reply@beautyparlor.com\r\n";
    $headers .= "Reply-To: $email\r\n";

    
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" href="images/fav.jpg" type="image/x-icon"> 
    <title>Contact Us | Beauty Parlor</title>
    <script type="text/javascript">
        function showPopup() {
            alert("Email sent successfully!");
        }
    </script>
    <style>
        /* Basic reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            color: #333;
            background-image: url('images/backgrnd.jpg');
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

        .contact-header {
            text-align: center;
            padding: 50px 20px;
            background-color: #e8dfe2;
        }

        .contact-header h1 {
            font-size: 2.5em;
            color: #681c43;
            margin-bottom: 10px;
        }

        .contact-header p {
            font-size: 1.1em;
            color: #555;
        }

        .contact-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        .contact-form {
            display: flex;
            flex-direction: column;
        }

        .contact-form label {
            margin-bottom: 5px;
            font-weight: bold;
            color: #b73e42;
        }

        .contact-form input, .contact-form textarea {
            margin-bottom: 20px;
            padding: 10px;
            border: 1px solid #e0e0e0;
            border-radius: 5px;
            font-size: 1em;
        }

        .contact-form textarea {
            height: 150px;
        }

        .contact-form button {
            padding: 10px;
            background-color: #ff6f61;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
        }

        .contact-form button:hover {
            background-color: #ff4a3b;
        }

        .contact-info {
            margin-top: 30px;
        }

        .contact-info p {
            margin-bottom: 15px;
            font-size: 1.1em;
        }

        .social-media {
            margin-top: 20px;
        }

        .social-media a {
            margin: 0 10px;
            color: #ff6f61;
            text-decoration: none;
            font-size: 1.2em;
        }

        .social-media a:hover {
            color: #ffd700;
        }

        footer {
            background-color: #ff6f61;
            color: white;
            padding: 20px;
            text-align: center;
        }

        footer a {
            color: white;
            margin: 0 15px;
            text-decoration: none;
        }

        footer a:hover {
            color: #ffd700;
        }

        @media (max-width: 768px) {
            .contact-container {
                margin: 20px;
                padding: 15px;
            }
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
            </ul>
        </nav>
    </header>

    <section class="contact-header">
        <h1>Contact Us</h1>
        <p>We'd love to hear from you! Please reach out to us with any questions, comments, or feedback.</p>
    </section>

    <div class="contact-container">
        <form class="contact-form" method="POST" action="">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" placeholder="Enter your name" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>

            <label for="message">Message</label>
            <textarea id="message" name="message" placeholder="Write your message here" required></textarea>

            <button type="submit" onclick="showPopup()">Submit</button>
        </form>

        <div class="contact-info">
            <p><strong>Email:</strong> info@beautyparlor.com</p>
            <p><strong>Phone:</strong> (123) 456-7890</p>
            <p><strong>Address:</strong> 123 Beauty Street, Glamour City, 45678</p>
        </div>

        <div class="social-media">
            <p>Follow us on social media:</p>
            <a href="#">Instagram</a>
            <a href="#">Facebook</a>
            <a href="#">Twitter</a>
        </div>
    </div>

    <footer id="footer">
        <p>&copy; 2024 Beauty Parlor. All rights reserved.</p>
        <a href="#">Privacy Policy</a> | 
        <a href="#">Terms of Service</a>
    </footer>
</body>
</html>

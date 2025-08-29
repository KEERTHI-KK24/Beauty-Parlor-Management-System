<?php
// Start the session
session_start();

// Include the database connection
require 'db.php';

// Optional: You can add logic here to fetch data, such as user information
// Example: Fetch user info if logged in
$user = null;
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = :user_id");
    $stmt->execute(['user_id' => $_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="images/fav.jpg" type="image/x-icon"> <!-- Add this line -->
    <link rel="stylesheet" href="styles.css">
    <title> ❤️ Beauty Parlor Management System</title>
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
            background-image: url('images/backgrnd.jpg');
            background-size: cover;
            background-position: center;
            height: 400px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
            padding: 20px;
            position: relative;
        }

        .hero:after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5); /* Dark overlay */
        }

        .hero h1 {
            font-size: 3em;
            margin-bottom: 10px;
            z-index: 1;
        }

        .cta-button {
            background-color: #ffd700; /* Golden button */
            color: #ff6f61;
            margin-top: 15px;
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s;
            z-index: 1;
        }

        .cta-button:hover {
            background-color: #ff6f61; /* Reverse colors on hover */
            color: white;
        }

        .services {
            padding: 40px 20px;
            background-color: #ffffff;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .service-grid {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
        }

        .service {
            width: 300px;
            padding: 20px;
            margin: 20px;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
            background-color: #f9f9f9;
        }

        .service:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .service img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .service h3 {
            font-size: 1.5em;
            margin: 10px 0;
            color: #ff6f61;
        }

        .service p {
            padding: 0 10px 10px;
            font-size: 0.9em;
            margin-bottom: 10px;
            color: #555;
        }

        .about, .testimonials, .promotions {
            padding: 40px 20px;
            text-align: center;
        }

        .promo {
            margin-bottom: 20px;
        }

        .about h2, .testimonials h2, .promotions h2 {
            color: #ff6f61;
            margin-bottom: 20px;
        }

        footer {
            background-color: #ff6f61;
            color: white;
            padding: 20px;
            text-align: center;
            
        }

        .social-media a {
            margin: 0 10px;
            color: white;
            text-decoration: none;
            transition: color 0.3s;
        }

        .social-media a:hover {
            color: #ffd700; /* Golden color on hover */
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .service-grid {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">Beauty Parlor</div>
        <nav>
            <ul>
                <li><a>Home</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="booking.php">Book Appointment</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="signup.php">Sign Up</a></li>
                <li><a href="adminup.php">Admin</a></li>
                <li><a href="contact.php">Contact</a></li>
                
            </ul>
        </nav>
    </header>

    <section class="hero">
        <h1>Your Beauty, Our Passion</h1>
        <a href="booking.php" class="cta-button">Book Your Appointment</a>
    </section>

    <section class="services">
        <h2>Featured Services</h2>
        <div class="service-grid">
            <div class="service">
                <img src="images/haircut.jpg" alt="Haircut">
                <h3>Haircut</h3>
                <p>Revitalize your look with our expert cuts.</p>
                <a href="booking.php" class="cta-button">Book Now</a>
            </div>
            <div class="service">
                <img src="images/facial.jpg" alt="Facial">
                <h3>Facial</h3>
                <p>Relax and rejuvenate with our soothing facials.</p>
                <a href="booking.php" class="cta-button">Book Now</a>
            </div>
            <div class="service">
                <img src="images/manicure.jpg" alt="Manicure">
                <h3>Manicure</h3>
                <p>Keep your hands looking beautiful and polished.</p>
                <a href="booking.php" class="cta-button">Book Now</a>
            </div>

            <div class="service">
                <img src="images/spa.jpg" alt="Spa">
                <h3>Spa</h3>
                <p>Indulge in relaxation with our signature spa treatments.</p>
                <a href="booking.php" class="cta-button">Book Now</a>
            </div>
            <div class="service">
                <img src="images/makeup.jpg" alt="Makeup">
                <h3>Makeup</h3>
                <p>Enhance your beauty with professional makeup services.</p>
                <a href="booking.php" class="cta-button">Book Now</a>
            </div>
            <div class="service">
                <img src="images/hairstyling.jpg" alt="Hair Styling">
                <h3>Hair Styling</h3>
                <p>Transform your look with our expert styling services.</p>
                <a href="booking.php" class="cta-button">Book Now</a>
            </div>

            <div class="service">
                <img src="images/pedicure.jpg" alt="Pedicure">
                <h3>Pedicure</h3>
                <p>Pamper your feet with our luxurious pedicure services.</p>
                <a href="booking.php" class="cta-button">Book Now</a>
            </div>
            
            <div class="service">
                <img src="images/waxing.jpg" alt="Waxing">
                <h3>Waxing</h3>
                <p>Experience smooth skin with our professional waxing services.</p>
                <a href="booking.php" class="cta-button">Book Now</a>
            </div>
        </div>
    </section>

    <section class="testimonials">
        <h2>Customer Testimonials</h2>
        <blockquote>
            "Best salon experience ever! Highly recommend!" - Jane Doe
        </blockquote>
        <blockquote>
            "The staff is so friendly and skilled. I always leave feeling fabulous!" - John Smith
        </blockquote>
        <blockquote>
            "The pedicure was heavenly! I'll definitely be coming back." - Sarah Williams
        </blockquote>
    </section>

    <section class="promotions">
        <h2>Current Promotions</h2>
        <p>Check out our special offers this month!</p>
        <ul class="promo">
            <li>20% off on all facials!</li>
            <li>Free manicure with any haircut.</li>
            <li>Refer a friend and both get 10% off your next service! </li>
        </ul>
        
        <a href="#" class="cta-button">View All Promotions</a>
    </section>

    <section class="about">
        <h2>About Us</h2>
        <p>We are dedicated to providing top-notch beauty services with a personal touch. Our experienced staff is here to make you feel beautiful and confident.</p>
    </section>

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


<?php
// Start the session
session_start();

// Include the database connection
require 'db.php';

// Optional: You can add logic here to fetch services from the database if needed
// Example: Fetch services if stored in the database
// $stmt = $pdo->query("SELECT * FROM services");
// $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="images/fav.jpg" type="image/x-icon">
    <link rel="stylesheet" href="styles.css">
    <title>Services - Beauty Parlor</title>
    <style>
        /* Inherit the styles from the main page */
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
            color: #ffd700;
        }

        .services-page {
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
            font-size: 1em;
            margin-bottom: 10px;
            color: #555;
        }

        .cta-button {
            background-color: #ffd700;
            color: #ff6f61;
            margin-top: 15px;
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s;
        }

        .cta-button:hover {
            background-color: #c1203e;
            color: white;
        }

        .booking {
            margin-left: 700px;
        }

        footer {
            background-color: #ff6f61;
            color: white;
            padding: 20px;
            text-align: center;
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
                <li><a href="index.php">Home</a></li>
                <li><a href="booking.php">Book Appointment</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="#footer">About Us</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
    </header>

    <section class="services-page">
        <h2>Our Beauty Services</h2>
        <div class="service-grid">
            <div class="service">
                <img src="images/haircut.jpg" alt="Haircut">
                <h3>Haircut</h3>
                <p>$50</p>
            </div>
            <div class="service">
                <img src="images/facial.jpg" alt="Facial">
                <h3>Facial</h3>
                <p>$60</p>
            </div>
            <div class="service">
                <img src="images/manicure.jpg" alt="Manicure">
                <h3>Manicure</h3>
                <p>$30</p>
            </div>
            <div class="service">
                <img src="images/pedicure.jpg" alt="Pedicure">
                <h3>Pedicure</h3>
                <p>$35</p>
            </div>
            <div class="service">
                <img src="images/hairspa.jpg" alt="Hair Spa">
                <h3>Hair Spa</h3>
                <p>$80</p>
            </div>
            <div class="service">
                <img src="images/waxing.jpg" alt="Waxing">
                <h3>Waxing</h3>
                <p>$40</p>
            </div>
            <div class="service">
                <img src="images/makeup.jpg" alt="Makeup">
                <h3>Makeup</h3>
                <p>$75</p>
            </div>
            <div class="service">
                <img src="images/haircolor.jpg" alt="Hair Coloring">
                <h3>Hair Coloring</h3>
                <p>$90</p>
            </div>
            <div class="service">
                <img src="images/threading.jpg" alt="Threading">
                <h3>Threading</h3>
                <p>$25</p>
            </div>
            <div class="service">
                <img src="images/bridalmakeup.jpg" alt="Bridal Makeup">
                <h3>Bridal Makeup</h3>
                <p>$150</p>
            </div>
            <div class="service">
                <img src="images/keratin.jpg" alt="Keratin Treatment">
                <h3>Keratin Treatment</h3>
                <p>$100</p>
            </div>
            <div class="service">
                <img src="images/bodyscrub.jpg" alt="Body Scrub">
                <h3>Body Scrub</h3>
                <p>$70</p>
            </div>
            <div class="service">
                <img src="images/hairstyling.jpg" alt="Hair Styling">
                <h3>Hair Styling</h3>
                <p>$45</p>
            </div>
            <div class="service">
                <img src="images/hairmassage.jpg" alt="Hair Massage">
                <h3>Hair Massage</h3>
                <p>$50</p>
            </div>
            <div class="service">
                <img src="images/nailart.jpg" alt="Nail Art">
                <h3>Nail Art</h3>
                <p>$40</p>
            </div>
        </div>
    </section>

    <section class="booking">
        <a href="booking.php" class="cta-button">Book Now</a>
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

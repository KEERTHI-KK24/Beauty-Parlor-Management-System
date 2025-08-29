<?php
session_start();
require 'db.php'; // Include your database connection

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch user ID from session
$userId = $_SESSION['user_id'];

// Fetching booking history

$stmt = $pdo->prepare("SELECT Appointment.*, Service.service_name 
                       FROM Appointment 
                       JOIN Service ON Appointment.service_id = Service.service_id
                       WHERE Appointment.user_id = :user_id 
                       ORDER BY appointment_date DESC" );
$stmt->bindParam(':user_id', $userId);
$stmt->execute();

$appointment = $stmt->fetchAll(PDO::FETCH_ASSOC); // Fetch all bookings

// Fetching payment history
$stmt = $pdo->prepare("SELECT * FROM payment WHERE user_id = :user_id ORDER BY payment_date DESC");
$stmt->bindParam(':user_id', $userId);
$stmt->execute();
$payment = $stmt->fetchAll(PDO::FETCH_ASSOC); // Fetch all payments

// Fetching user reviews
// Fetching user reviews with service names
$stmt = $pdo->prepare("SELECT Review.*, Service.service_name 
                       FROM Review 
                       JOIN Service ON Review.service_id = Service.service_id
                       WHERE Review.user_id = :user_id
                       ORDER BY Review.review_date DESC");
$stmt->bindParam(':user_id', $userId);
$stmt->execute();
$userReviews = $stmt->fetchAll(PDO::FETCH_ASSOC); // Fetch all reviews

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="images/fav.jpg" type="image/x-icon">
    <link rel="stylesheet" href="styles.css">
    <title>User Dashboard - Beauty Parlor</title>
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
            color: #ffd700;
        }

        .hero {
            background-image: url('https://naomisheadmasters.com/wp-content/uploads/2023/12/1679020438_en-idei-club-p-luxury-hair-salon-intere-instagram-11.jpg');
            background-size: cover;
            height: 300px;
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

        .dashboard-container {
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin: 20px;
        }

        h2 {
            color: #ff6f61;
            margin-bottom: 20px;
        }

        .section {
            margin-bottom: 30px;
            border: 1px solid #ddd; /* Border for section */
            border-radius: 5px; /* Rounded corners */
            padding: 15px; /* Padding inside the section */
            background-color: #f9f9f9; /* Light background */
        }

        ul {
            list-style: none; /* Remove default list styling */
            padding: 0; /* Remove default padding */
        }

        li {
            padding: 8px; /* Padding for list items */
            border-bottom: 1px solid #eee; /* Bottom border for items */
        }

        li:last-child {
            border-bottom: none; /* Remove bottom border from last item */
        }

        .no-data {
            color: #999; /* Grey color for no data messages */
            font-style: italic;
            padding: 10px 0;
        }

        .reviews-button {
            background-color: #ff6f61;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }

        .reviews-button:hover {
            background-color: #ffd700;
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
            color: #ffd700;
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
            <li><a href="logout.php">Sign Out</a></li>
        </ul>
    </nav>
</header>

<section class="hero">
    <h1>Your Dashboard</h1>
    <p>Welcome, <?= htmlspecialchars($_SESSION['username']); ?>!</p>
    <a href="booking.php" class="cta-button">Book Your Appointment</a>
</section>

<div class="dashboard-container">
    <div class="section">
        <h2>Booking History</h2>
        <ul>
            <?php
            if (empty($appointment)) {
                echo "<li class='no-data'>No booking history available.</li>";
            } else {
                foreach ($appointment as $booking) {
                    echo "<li>Appointment for ".htmlspecialchars(string:$booking['service_name']) ." on ". htmlspecialchars($booking['appointment_date']) ."  [".htmlspecialchars($booking['status'])."]". "</li>";
                }
            }
            ?>
        </ul>
    </div>

    <div class="section">
        <h2>Payments</h2>
        <ul>
            <?php
            if (empty($payment)) {
                echo "<li class='no-data'>No payment history available.</li>";
            } else {
                foreach ($payment as $payments) {
                    echo "<li>Payment of $" . htmlspecialchars($payments['amount']) . " on " . htmlspecialchars($payments['payment_date']) . " [".htmlspecialchars($payments['status'])."]". "</li>";
                }
            }
            ?>
        </ul>
    </div>

    <div class="section">
    <h2>Add a Review</h2>
    <form action="submit_review.php" method="POST">
        <!-- Review Textarea -->
        <textarea name="review" placeholder="Write your review..." required></textarea>
        
        <!-- Rating Dropdown (1-5) -->
        <label for="rating">Rating:</label>
        <select name="rating" id="rating" required>
            <option value="">Select Rating</option>
            <option value="1">1 - Poor</option>
            <option value="2">2 - Fair</option>
            <option value="3">3 - Good</option>
            <option value="4">4 - Very Good</option>
            <option value="5">5 - Excellent</option>
        </select>

        <!-- Service ID Dropdown -->
        <label for="service_id">Select Service:</label>
        <select name="service_id" id="service_id" required>
            <option value="">Select Service</option>
            <?php
            // Fetch available services from the database
            $stmt = $pdo->prepare("SELECT service_id, service_name FROM Service");
            $stmt->execute();
            $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Populate the dropdown with available services
            foreach ($services as $service) {
                echo "<option value='" . htmlspecialchars($service['service_id']) . "'>" . htmlspecialchars($service['service_name']) . "</option>";
            }
            ?>
        </select>

        <!-- Hidden Field for User ID -->
        <input type="hidden" name="user_id" value="<?= htmlspecialchars($_SESSION['user_id']); ?>">

        <button type="submit" class="reviews-button">Submit Review</button>
    </form>
</div>


    <div class="section">
        <h2>Your Reviews</h2>
        <ul>
            <?php
            if (empty($userReviews)) {
                echo "<li class='no-data'>No reviews available.</li>";
            } else {
                foreach ($userReviews as $userReview) {
                    echo "<li>" .htmlspecialchars($userReview['comments'])."  [ ".htmlspecialchars($userReview['service_name'])." ". htmlspecialchars($userReview['rating']) ."⭐ "."] ". " <small>(Submitted on " . htmlspecialchars($userReview['review_date']) . ")</small></li>";
                }
            }
            ?>
        </ul>
    </div>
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

<?php
session_start();
require 'db.php'; // Include your database connection

// Check if the user is logged in; if not, redirect to login page
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get the logged-in user's ID
$userId = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form data
    $firstName = $_POST['first_name'];
    $lastName = $_POST['last_name'];
    $phone = $_POST['phone_number'];
    $email = $_POST['email'];
    $service = $_POST['service'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    // Check if customer already exists
    $stmt = $pdo->prepare("SELECT user_id FROM Customer WHERE email = ?");
    $stmt->execute([$email]);
    $customer = $stmt->fetch();

    // If customer doesn't exist, insert new customer
    if (!$customer) {
        $stmt = $pdo->prepare("INSERT INTO Customer (first_name, last_name, phone_number, email, user_id, registration_date) VALUES (?, ?, ?, ?, ?, CURDATE())");
        $stmt->execute([$firstName, $lastName, $phone, $email, $userId]); // Use logged-in user ID
        $customerId = $pdo->lastInsertId(); // Get the new customer ID
    } else {
        $customerId = $customer['user_id']; // Use existing customer ID
    }

    // Get the service ID
    $stmt = $pdo->prepare("SELECT service_id FROM Service WHERE service_name = ?");
    $stmt->execute([$service]);
    $serviceData = $stmt->fetch();

    if ($serviceData) {
        $serviceId = $serviceData['service_id'];

        // Insert the appointment into the Appointment table
        $stmt = $pdo->prepare("INSERT INTO Appointment (user_id, service_id, appointment_date, status) VALUES (?, ?, ?, 'Scheduled')");
        if ($stmt->execute([$userId, $serviceId, "$date $time"])) { // Use userId instead of user_id
            $_SESSION['booking_success'] = "Booking successful!";
            header('Location: dashboard.php'); // Redirect to the dashboard
            exit();
        }
    } else {
        $_SESSION['booking_error'] = "Service not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Booking - Beauty Parlor</title>
    <link rel="icon" href="images/fav.jpg" type="image/x-icon">
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Your existing styles */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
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
            color: #ffd700;
        }

        .appointment-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        h2 {
            text-align: center;
            color: #ff6f61;
            margin-bottom: 30px;
        }

        form label {
            font-weight: bold;
            color: #aa2c5a;
        }

        form input, form select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #e0e0e0;
        }

        form button {
            width: 100%;
            padding: 15px;
            background-color: #ff6f61;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1.1em;
        }

        form button:hover {
            background-color: #ff4a3b;
        }

        .price {
            font-size: 1.2em;
            margin-top: 10px;
            margin-bottom: 10px;
            color: #190e15;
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
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
    </header>

    <section class="appointment-container">
        <h2>Book Your Appointment</h2>
        <form id="appointment-form" method="POST">
            <label for="first_name">First Name:</label>
            <input type="text" id="first_name" name="first_name" placeholder="Enter your first name" required>

            <label for="last_name">Last Name:</label>
            <input type="text" id="last_name" name="last_name" placeholder="Enter your last name" required>

            <label for="phone">Phone Number:</label>
            <input type="tel" id="phone_number" name="phone_number" placeholder="Enter your phone number" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>

            <label for="service">Select Service:</label>
            <select id="service" name="service" required onchange="updatePrice()">
                <option value="" disabled selected>Select a service</option>
                <option value="Haircut">Haircut - $50</option>
                <option value="Facial">Facial - $60</option>
                <option value="Manicure">Manicure - $30</option>
                <option value="Pedicure">Pedicure - $35</option>
                <option value="Hair Spa">Hair Spa - $80</option>
                <option value="Waxing">Waxing - $40</option>
                <option value="Makeup">Makeup - $75</option>
                <option value="Hair Coloring">Hair Coloring - $90</option>
                <option value="Threading">Threading - $25</option>
                <option value="Bridal Makeup">Bridal Makeup - $150</option>
                <option value="Keratin Treatment">Keratin Treatment - $100</option>
                <option value="Body Scrub">Body Scrub - $70</option>
                <option value="Hair Styling">Hair Styling - $45</option>
                <option value="Hair Massage">Hair Massage - $50</option>
                <option value="Nail Art">Nail Art - $40</option>
            </select>

            <div class="price" id="price-display">Price: $0</div>

            <label for="date">Appointment Date:</label>
            <input type="date" id="date" name="date" required>

            <label for="time">Preferred Time:</label>
            <input type="time" id="time" name="time" required>

            <button type="submit">Book Appointment</button>
        </form>
    </section>

    <footer>
        <p>&copy; 2024 Beauty Parlor. All rights reserved.</p>
    </footer>

    <script>
        function updatePrice() {
            const serviceElement = document.getElementById("service");
            const priceDisplay = document.getElementById("price-display");

            const selectedService = serviceElement.options[serviceElement.selectedIndex].text;
            const price = selectedService.match(/\$[0-9]+/); // Extract the price from the selected option

            priceDisplay.textContent = price ? `Price: ${price[0]}` : "Price: $0";
        }
    </script>
</body>
</html>

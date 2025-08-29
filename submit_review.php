
<?php
session_start();
require 'db.php'; // Your database connection file

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Handle the form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get review data
    $user_id = $_SESSION['user_id'];
    $serviceId = $_POST['service_id']; // Service ID from the form
    $review = $_POST['review'];        // Review text from the form
    $rating = $_POST['rating'];        // Rating from the form

    // Sanitize review text to prevent XSS attacks
    $review = htmlspecialchars($review, ENT_QUOTES, 'UTF-8');

    // Prepare the SQL query to insert data into the review table
    $stmt = $pdo->prepare("INSERT INTO review (user_id, service_id, comments, rating) 
                           VALUES (:user_id, :service_id, :review, :rating)");

    // Bind parameters to the SQL query
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->bindParam(':service_id', $serviceId, PDO::PARAM_INT);
    $stmt->bindParam(':review', $review, PDO::PARAM_STR);
    $stmt->bindParam(':rating', $rating, PDO::PARAM_INT);

    // Execute the query
    if ($stmt->execute()) {
        // Redirect to dashboard after successful review submission
        header("Location: dashboard.php");
        exit();
    } else {
        // Handle error (optional)
        echo "Error: Could not submit your review.";
    }
}
?>



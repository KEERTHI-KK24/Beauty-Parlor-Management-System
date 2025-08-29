<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "table";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare and bind
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = htmlspecialchars($_POST['first_name']);
    $last_name = htmlspecialchars($_POST['last_name']);
    $position = htmlspecialchars($_POST['position']);
    $phone_number = htmlspecialchars($_POST['phone_number']);
    $email = htmlspecialchars($_POST['email']);
    $hire_date = htmlspecialchars($_POST['hire_date']);

    $stmt = $conn->prepare("INSERT INTO staff (first_name, last_name, position, phone_number, email, hire_date) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $first_name, $last_name, $position, $phone_number, $email, $hire_date);

    if ($stmt->execute()) {
        echo "New staff member added successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();

// Redirect back to the staff page or refresh the table
header("Location: adminup.php"); // Adjust as needed
exit();
?>

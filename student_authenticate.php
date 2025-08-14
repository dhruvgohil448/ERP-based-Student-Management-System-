<?php
session_start(); // Start session

// Database connection settings
$host = "localhost";
$username = "root"; // Default username for XAMPP MySQL
$password = ""; // Default password for XAMPP MySQL
$database = "student_db"; // Name of your database

// Establish database connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $username = $_POST["username"];
    $password = $_POST["password"];
    
    // Sanitize inputs to prevent SQL injection
    $username = mysqli_real_escape_string($conn, $username);
    $password = mysqli_real_escape_string($conn, $password);
    
    // Query to check if username and password match
    $sql = "SELECT * FROM student_login WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $sql);
    
    // Check if query returned any rows
    if (mysqli_num_rows($result) == 1) {
        // Authentication successful
        $_SESSION["student_logged_in"] = true; // Set session variable to indicate user is logged in
        header("Location: student_dashboard.php"); // Redirect to student dashboard
        exit;
    } else {
        // Authentication failed
        header("Location: student_login.php?error=1"); // Redirect back to login page with error message
        exit;
    }
} else {
    // Redirect back to login page if accessed directly without form submission
    header("Location: student_login.php");
    exit;
}

// Close database connection
mysqli_close($conn);
?>
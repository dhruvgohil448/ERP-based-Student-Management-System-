<?php
session_start();

$servername = "localhost";
$username = "root"; // Replace with your MySQL username
$password = ""; // Replace with your MySQL password
$dbname = "school_db"; // Replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if roll number and course are submitted
if(isset($_POST['roll_no']) && isset($_POST['course'])){
    $roll_no = $conn->real_escape_string($_POST['roll_no']);
    $course = $conn->real_escape_string($_POST['course']);

    // Check if the certificate exists in the certificates table
    $query = "SELECT * FROM certificates WHERE roll_no = '$roll_no' AND course = '$course'";
    $result = $conn->query($query);

    if($result && $result->num_rows > 0) {
        // Certificate exists, proceed with certificate generation logic

        // Store roll number and course in session
        $_SESSION['roll_no'] = $roll_no;
        $_SESSION['course'] = $course;

        // Redirect to the certificate generation page
        header("Location: generate_certificate.php");
        exit();
    } else {
        // Certificate does not exist, redirect back to the input page
        header("Location: certificate_input.php");
        exit();
    }
}

// If roll number and course are not submitted, redirect to the input page
header("Location: certificate_input.php");
exit();
?>

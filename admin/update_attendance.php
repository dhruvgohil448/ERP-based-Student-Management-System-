<?php
// Check if the form is submitted and all required fields are set
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["roll_no"]) && isset($_POST["total_lectures"]) && isset($_POST["lectures_attended"])) {
    // Database connection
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

    // Sanitize user input
    $roll_no = mysqli_real_escape_string($conn, $_POST["roll_no"]);
    $total_lectures = mysqli_real_escape_string($conn, $_POST["total_lectures"]);
    $lectures_attended = mysqli_real_escape_string($conn, $_POST["lectures_attended"]);

    // Calculate attendance percentage
    $attendance_percentage = ($total_lectures > 0) ? ($lectures_attended / $total_lectures) * 100 : 0;

    // Update attendance percentage in the database
    $sql = "UPDATE students SET total_lectures = '$total_lectures', lectures_attended = '$lectures_attended', attendance = '$attendance_percentage' WHERE roll_no = '$roll_no'";

    if ($conn->query($sql) === TRUE){
        echo "<script type='text/javascript'>
          alert('Attendance updated successfully');
          window.location.href = 'dashboard.php';
        </script>";
      }
      else{
        echo "<script type='text/javascript'>
          alert('Error updating attendance');
          window.location.href = 'addResult.php';
        </script>";
      }

    $conn->close();
} else {
    echo "Invalid request";
}
?>

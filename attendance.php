<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Attendance</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<div class="container">
    <h2 class="text-center mb-4">View Attendance</h2>

    <form method="post">
        <div class="form-group">
            <label for="roll_no">Enter Your Roll Number:</label>
            <input type="text" class="form-control" id="roll_no" name="roll_no" placeholder="Enter Roll Number">
        </div>
        <button type="submit" class="btn btn-primary">View Attendance</button>
    </form>

    <?php
    // Check if the form is submitted and roll_no field is set
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["roll_no"])) {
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

        // Query to fetch student details
        $sql = "SELECT * FROM students WHERE roll_no = '$roll_no'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            // Output student details and attendance
            $row = $result->fetch_assoc();
            echo "<h4>Your Attendance Details:</h4>";
            echo "<p><strong>Name:</strong> " . $row["fname"] . " " . $row["lname"] . "</p>";
            echo "<p><strong>Roll No:</strong> " . $row["roll_no"] . "</p>";
            echo "<p><strong>Total Lectures:</strong> " . $row["total_lectures"] . "</p>";
            echo "<p><strong>Lectures Attended:</strong> " . $row["lectures_attended"] . "</p>";
            echo "<p><strong>Attendance Percentage:</strong> " . $row["attendance"] . "%</p>";

          // Calculate pixels based on centimeters (assuming 96 DPI)
$width_cm = 5; // Reduced width in centimeters
$height_cm = 5; // Reduced height in centimeters
$width_px = $width_cm * 20 / 2.54; // Convert cm to pixels (1 inch = 2.54 cm)
$height_px = $height_cm * 20 / 2.54; // Convert cm to pixels (1 inch = 2.54 cm)

// Add a canvas element for the pie chart with very small size
echo '<canvas id="attendanceChart" width="' . $width_px . '" height="' . $height_px . '"></canvas>';


            echo '<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.3/Chart.min.js"></script>';
            echo '<script>';
            echo 'var ctx = document.getElementById("attendanceChart").getContext("2d");';
            echo 'var attendanceChart = new Chart(ctx, {';
            echo 'type: "pie",';
            echo 'data: {';
            echo 'labels: ["Attended", "Missed"],';
            echo 'datasets: [{';
            echo 'label: "Attendance",';
            echo 'data: [' . $row["lectures_attended"] . ', ' . ($row["total_lectures"] - $row["lectures_attended"]) . '],';
            echo 'backgroundColor: ["#36a2eb", "#ff6384"]';
            echo '}]';
            echo '},';
            echo 'options: {';
            echo 'title: {';
            echo 'display: true,';
            echo 'text: "Attendance Breakdown"';
            echo '}';
            echo '}';
            echo '});';
            echo '</script>';
        } else {
            echo "No attendance record found for Roll Number: $roll_no";
        }
        $conn->close();
    }
    ?>

</div>

</body>
</html>

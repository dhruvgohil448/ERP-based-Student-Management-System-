<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Attendance</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<div class="container">
    <h2 class="text-center mb-4">Edit Attendance</h2>

    <form method="post">
        <div class="form-group">
            <label for="roll_no">Enter Roll Number:</label>
            <input type="text" class="form-control" id="roll_no" name="roll_no" placeholder="Enter Roll Number">
        </div>
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <?php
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
            // Output data of the student
            $row = $result->fetch_assoc();
            echo "<h4>Student Details:</h4>";
            echo "<p><strong>Name:</strong> " . $row["fname"] . " " . $row["lname"] . "</p>";
            echo "<p><strong>Roll No:</strong> " . $row["roll_no"] . "</p>";

            // Display form to edit attendance
            echo "<form method='post' action='update_attendance.php'>";
            echo "<input type='hidden' name='roll_no' value='" . $row["roll_no"] . "'>";
            echo "<div class='form-group'>";
            echo "<label for='total_lectures'>Total Number of Lectures:</label>";
            echo "<input type='number' class='form-control' id='total_lectures' name='total_lectures' value='" . $row["total_lectures"] . "' required>";
            echo "</div>";
            echo "<div class='form-group'>";
            echo "<label for='lectures_attended'>Total Number of Lectures Attended:</label>";
            echo "<input type='number' class='form-control' id='lectures_attended' name='lectures_attended' value='" . $row["lectures_attended"] . "' required>";
            echo "</div>";
            echo "<p><strong>Attendance Percentage:</strong> <span id='attendance_percentage'>" . calculateAttendancePercentage($row["total_lectures"], $row["lectures_attended"]) . "%</span></p>";
            echo "<button type='submit' class='btn btn-primary'>Update Attendance</button>";
            echo "</form>";
        } else {
            echo "No student found with Roll Number: $roll_no";
        }
        $conn->close();
    }

    // Function to calculate attendance percentage
    function calculateAttendancePercentage($total_lectures, $lectures_attended) {
        if ($total_lectures > 0) {
            return round(($lectures_attended / $total_lectures) * 100, 2);
        } else {
            return 0;
        }
    }
    ?>

    <script>
        // Function to update attendance percentage dynamically
        document.getElementById('total_lectures').addEventListener('input', updateAttendancePercentage);
        document.getElementById('lectures_attended').addEventListener('input', updateAttendancePercentage);

        function updateAttendancePercentage() {
            var totalLectures = parseInt(document.getElementById('total_lectures').value);
            var lecturesAttended = parseInt(document.getElementById('lectures_attended').value);
            var attendancePercentage = document.getElementById('attendance_percentage');

            if (!isNaN(totalLectures) && !isNaN(lecturesAttended)) {
                var percentage = (lecturesAttended / totalLectures) * 100;
                attendancePercentage.textContent = percentage.toFixed(2) + "%";
            }
        }
    </script>
</div>

</body>
</html>

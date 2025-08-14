<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Section Attendance</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<div class="container">
    <h2 class="text-center mb-4">View Section Attendance</h2>

    <form method="post">
        <div class="form-group">
            <label for="class">Select Class:</label>
            <select class="form-control" id="class" name="class">
                <option value="All">All</option>
                <option value="Fe">FE</option>
                <option value="Se">SE</option>
                <option value="Te">TE</option>
                <option value="Be">BE</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">View Attendance</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["class"])) {
        include('includes/connection.php');

        // Sanitize the input
        $class = mysqli_real_escape_string($connection, $_POST["class"]);

        // Query to fetch attendance based on selected class
        if ($class == "All") {
            $query = "SELECT * FROM students";
        } else {
            $query = "SELECT * FROM students WHERE class = '$class'";
        }
        $result = mysqli_query($connection, $query);

        if (mysqli_num_rows($result) > 0) {
            echo "<h3>Attendance";
            if ($class != "All") {
                echo " for Class $class";
            }
            echo ":</h3>";
            echo "<table class='table'>";
            echo "<thead><tr><th>Roll No</th><th>Name</th><th>Total Lectures</th><th>Lectures Attended</th><th>Attendance</th></tr></thead>";
            echo "<tbody>";
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row["roll_no"] . "</td>";
                echo "<td>" . $row["fname"] . " " . $row["lname"] . "</td>";
                echo "<td>" . $row["total_lectures"] . "</td>";
                echo "<td>" . $row["lectures_attended"] . "</td>";
                echo "<td>" . $row["attendance"] . "</td>";
                echo "</tr>";
            }
            echo "</tbody></table>";
        } else {
            echo "<p>No students found";
            if ($class != "All") {
                echo " for Class $class";
            }
            echo "</p>";
        }

        // Close connection
        mysqli_close($connection);
    }
    ?>

</div>

</body>
</html>

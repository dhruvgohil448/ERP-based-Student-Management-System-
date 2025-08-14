<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter Roll Number and Course</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h1>Enter Roll Number and Course</h1>
        <form method="post" action="">
            <div class="form-group">
                <label for="roll_no">Roll Number:</label>
                <input type="text" class="form-control" id="roll_no" name="roll_no" required>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
        <?php
        if(isset($_POST['roll_no'])) {
            $roll_no = $_POST['roll_no'];
            // Establish database connection
            $servername = "localhost";
            $username = "root"; // Replace with your MySQL username
            $password = ""; // Replace with your MySQL password
            $dbname = "school_db"; // Replace with your database name

            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Prepare and execute query to fetch unique courses for the provided roll number
            $query = "SELECT DISTINCT course FROM certificates WHERE roll_no = '$roll_no'";
            $result = $conn->query($query);

            if ($result->num_rows > 0) {
                echo "<h2>Select Course</h2>";
                echo "<table class='table'>";
                echo "<thead><tr><th>Course</th></tr></thead>";
                echo "<tbody>";
                while ($row = $result->fetch_assoc()) {
                    $course = $row['course'];
                    echo "<tr><td><a href='certificate_generation.php?roll_no=$roll_no&course=$course'>$course</a></td></tr>";
                }
                echo "</tbody></table>";
            } else {
                echo "No courses found for the provided roll number.";
            }

            // Close database connection
            $conn->close();
        }
        ?>
    </div>
</body>
</html>

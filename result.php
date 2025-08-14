<!DOCTYPE html>
<html>
<head>
    <title>Student Result</title>
    <style>
        .container {
            width: 80%;
            margin: 0 auto;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        th {
            background-color: #f2f2f2;
        }

        .print-button {
            margin-top: 20px;
        }
        
        /* Hide everything except the result when printing */
        @media print {
            body * {
                visibility: hidden;
            }
            .result, .result * {
                visibility: visible;
            }
            /* Hide the button when printing */
            .print-button {
                            display: none;
                        }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="result">
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                // Your PHP code to retrieve and display the result here
            }
            ?>
        </div>
    </div>
</body>
<body>
    <div class="container">
        <h2>Check Your Result</h2>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
            <label for="rollNo">Enter Your Roll Number:</label><br>
            <input type="text" id="rollNo" name="rollNo" required><br><br>
            <button type="submit">Check Result</button>
        </form>

        <div class="result">
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                // Retrieve roll number from the form
                $rollNo = $_POST["rollNo"];

                // Validate roll number (You can add your own validation rules here)
                if (isValidRollNumber($rollNo)) {
                    // Connect to the MySQL database
                    $servername = "localhost"; // Change this to your database server name if different
                    $username = "root"; // Change this to your database username
                    $password = ""; // Change this to your database password if set
                    $dbname = "school_db";

                    $conn = new mysqli($servername, $username, $password, $dbname);

                    // Check connection
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                    // Prepare SQL query to retrieve result based on roll number
                    $sql = "SELECT * FROM result WHERE roll_no = '$rollNo'";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        echo "<h3>Result for Roll Number: $rollNo</h3>";
                        echo "<table>";
                        echo "<tr><th>Subject</th><th>Marks 1</th><th>Marks 2</th><th>Marks 3</th></tr>";
                        // Output data of each row
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr><td>Maths4</td><td>".$row["hindi1"]."</td><td>".$row["hindi2"]."</td><td>".$row["hindi3"]."</td></tr>";
                            echo "<tr><td>AOA</td><td>".$row["english1"]."</td><td>".$row["english2"]."</td><td>".$row["english3"]."</td></tr>";
                            echo "<tr><td>DBMS</td><td>".$row["maths1"]."</td><td>".$row["maths2"]."</td><td>".$row["maths3"]."</td></tr>";
                            echo "<tr><td>Microprocessor</td><td>".$row["science1"]."</td><td>".$row["science2"]."</td><td>".$row["science3"]."</td></tr>";
                            echo "<tr><td>Operating System</td><td>".$row["social_sec1"]."</td><td>".$row["social_sec2"]."</td><td>".$row["social_sec3"]."</td></tr>";
                        }
                        echo "</table>";
                        echo '<button class="print-button" onclick="window.print()">Print Result</button>';
                    } else {
                        echo "<p>No result found for roll number $rollNo</p>";
                    }
                    
                    // Close database connection
                    $conn->close();
                } else {
                    // Display error message if roll number is invalid
                    echo "<p>Invalid roll number. Please enter a valid roll number.</p>";
                }
            }

            // Function to validate roll number (you can customize this according to your requirements)
            function isValidRollNumber($rollNo) {
                // Check if roll number meets certain criteria (e.g., length, format, etc.)
                // For demonstration purposes, let's assume any non-empty roll number is considered valid
                return !empty($rollNo);
            }
            ?>
        </div>
    </div>
</body>
</html>
